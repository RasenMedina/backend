<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Model d'usuaris
 * Descripció: Consultes preparades per comptes, perfil, permisos i contrasenyes.
 */
function buscarUsuari(PDO $pdo,string $email): ?array
{
    $q=$pdo->prepare('SELECT id,nickname,password,social_provider,blocked,auth_version FROM users WHERE email=?');
    $q->execute([$email]); return $q->fetch() ?: null;
}
function obtenirUsuari(PDO $pdo,int $id): ?array
{
    $q=$pdo->prepare('SELECT id,nickname,fullname,email,password,admin,blocked,auth_version,social_provider,image_mime FROM users WHERE id=?');
    $q->execute([$id]); return $q->fetch() ?: null;
}
function nicknameExisteix(PDO $pdo,string $nickname,int $excepte=0): bool
{
    $q=$pdo->prepare('SELECT 1 FROM users WHERE nickname=? AND id<>?');
    $q->execute([$nickname,$excepte]); return (bool)$q->fetchColumn();
}
function registrarUsuari(PDO $pdo,string $email,string $nickname,string $nom,string $password): void
{
    // password_hash genera un salt i un hash; no és xifrat reversible.
    $q=$pdo->prepare('INSERT INTO users (email,nickname,fullname,password) VALUES (?,?,?,?)');
    $q->execute([$email,$nickname,$nom,password_hash($password,PASSWORD_DEFAULT)]);
}
function llistarUsuaris(PDO $pdo): array
{
    // La resposta admin mai inclou contrasenyes ni tokens.
    return $pdo->query('SELECT id,nickname,email,admin,blocked FROM users ORDER BY id')->fetchAll();
}
function eliminarUsuari(PDO $pdo,int $id): bool
{
    // Els articles es conserven amb user_id=NULL; els tokens i preferències s'esborren en cascada.
    $q=$pdo->prepare('DELETE FROM users WHERE id=? AND admin=0');
    $q->execute([$id]); return $q->rowCount()===1;
}
function revocarTokens(PDO $pdo,int $id): void
{
    $q=$pdo->prepare('DELETE FROM remember_tokens WHERE user_id=?');
    $q->execute([$id]);
}
function canviarEstatUsuari(PDO $pdo,int $id,string $camp,int $valor,int $actual): bool
{
    // Només acceptem dos camps coneguts. No podem modificar el nostre propi rol/estat.
    if ($id===$actual || !in_array($camp,['admin','blocked'],true)) return false;
    // No bloquegem administradors; sí podem canviar el rol d'un altre compte actiu.
    $condicio=$camp==='blocked'?' AND admin=0':' AND blocked=0';
    $pdo->beginTransaction();
    try {
        // Bloquegem els admins actius durant el canvi: evitem que dos admins
        // es retirin el rol alhora i que un actor ja desautoritzat modifiqui comptes.
        $admins=$pdo->query('SELECT id FROM users WHERE admin=1 AND blocked=0 FOR UPDATE')->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array($actual,array_map('intval',$admins),true)) { $pdo->rollBack(); return false; }
        $q=$pdo->prepare("UPDATE users SET $camp=?,auth_version=auth_version+1 WHERE id=?".$condicio);
        $q->execute([$valor,$id]);
        if ($q->rowCount()!==1) { $pdo->rollBack(); return false; }
        revocarTokens($pdo,$id);
        $pdo->commit(); return true;
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}
function modificarPerfil(PDO $pdo,int $id,string $nickname,string $nom,?array $imatge,bool $treure): void
{
    if ($imatge!==null) {
        $q=$pdo->prepare('UPDATE users SET nickname=?,fullname=?,image_profile=?,image_mime=? WHERE id=?');
        $q->execute([$nickname,$nom,$imatge['bytes'],$imatge['mime'],$id]);
    } elseif ($treure) {
        $q=$pdo->prepare('UPDATE users SET nickname=?,fullname=?,image_profile=NULL,image_mime=NULL WHERE id=?');
        $q->execute([$nickname,$nom,$id]);
    } else {
        $q=$pdo->prepare('UPDATE users SET nickname=?,fullname=? WHERE id=?');
        $q->execute([$nickname,$nom,$id]);
    }
}
function obtenirAvatar(PDO $pdo,int $id): ?array
{
    $q=$pdo->prepare('SELECT image_profile,image_mime FROM users WHERE id=? AND image_profile IS NOT NULL');
    $q->execute([$id]); return $q->fetch() ?: null;
}
function modificarContrasenya(PDO $pdo,int $id,string $password,string $hashActual): bool
{
    // Transacció: actualitzem el hash i invalidem tots els tokens junts.
    $pdo->beginTransaction();
    try {
        $q=$pdo->prepare('UPDATE users SET password=?,auth_version=auth_version+1,reset_token=NULL,reset_token_expiry=NULL WHERE id=? AND password=?');
        $q->execute([password_hash($password,PASSWORD_DEFAULT),$id,$hashActual]);
        if ($q->rowCount()!==1) { $pdo->rollBack(); return false; }
        revocarTokens($pdo,$id);
        $pdo->commit(); return true;
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
}

// Identitat social única, independent del correu electrònic.
function buscarUsuariSocial(PDO $pdo,string $sub): ?array
{
    $q=$pdo->prepare("SELECT id,nickname,auth_version,blocked FROM users WHERE social_provider='Google' AND social_id=?");
    $q->execute([$sub]); return $q->fetch() ?: null;
}
function crearUsuariSocial(PDO $pdo,string $sub,string $email,string $nom): void
{
    // El compte social no té una contrasenya local utilitzable.
    $hash=password_hash(bin2hex(random_bytes(32)),PASSWORD_DEFAULT);
    $nickname='google_'.bin2hex(random_bytes(5));
    $q=$pdo->prepare("INSERT INTO users(nickname,fullname,email,password,social_provider,social_id) VALUES (?,?,?,?,'Google',?)");
    $q->execute([$nickname,mb_substr($nom,0,100),$email,$hash,$sub]);
}
