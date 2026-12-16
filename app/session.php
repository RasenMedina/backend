<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Sessions i recordatori
 * Descripció: Autenticació, caducitat, CSRF, permisos i tokens persistents.
 */

function esHttps(): bool
{
    return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
}

// Separem instal·lacions encara que comparteixin el localhost i la base de dades.
function nomCookieRecordar(): string { return 'ras_remember_' . substr(hash('sha256',BASE_URL),0,12); }
function opcionsCookie(int $caducitat): array
{
    return ['expires'=>$caducitat, 'path'=>BASE_URL, 'secure'=>esHttps(),
        'httponly'=>true, 'samesite'=>'Lax'];
}
function cookieRecordar(string $token, int $caducitat): void
{
    setcookie(nomCookieRecordar(),$token,opcionsCookie($caducitat));
}

// El token aleatori queda al navegador; la BD guarda només SHA-256 i la caducitat.
function recordarUsuari(PDO $pdo,int $id): void
{
    $token = bin2hex(random_bytes(32));
    $pdo->exec('DELETE FROM remember_tokens WHERE expires_at <= NOW()');
    $q=$pdo->prepare('INSERT INTO remember_tokens(user_id,token_hash,expires_at) VALUES (?,?,DATE_ADD(NOW(), INTERVAL 30 DAY))');
    $q->execute([$id,hash('sha256',$token)]);
    cookieRecordar($token,time()+30*86400);
}
function revocarRecordatori(): void
{
    $nom=nomCookieRecordar();
    $token=$_COOKIE[$nom]??null;
    if (is_string($token) && preg_match('/^[a-f0-9]{64}$/D',$token)) {
        $q=connectarBD()->prepare('DELETE FROM remember_tokens WHERE token_hash=?');
        $q->execute([hash('sha256',$token)]);
    }
    cookieRecordar('',time()-3600);
    unset($_COOKIE[$nom]);
}
function agentNavegador(): string
{
    return hash('sha256', (string)($_SERVER['HTTP_USER_AGENT'] ?? ''));
}
function iniciarSessio(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode','1');
    ini_set('session.use_only_cookies','1');
    ini_set('session.use_trans_sid','0');
    ini_set('session.gc_maxlifetime','3600');
    session_name('RASFOOTBALL' . substr(hash('sha256',BASE_URL),0,12));
    session_set_cookie_params(['lifetime'=>0,'path'=>BASE_URL,'httponly'=>true,
        'secure'=>esHttps(),'samesite'=>'Lax']);
    session_start();

    // Una sessió oberta deixa de ser vàlida si canvia la identitat, el navegador
    // o la versió d'autenticació (canvi de contrasenya, bloqueig, canvi de rol).
    if (isset($_SESSION['user_id'])) {
        $usuari = obtenirUsuari(connectarBD(),(int)$_SESSION['user_id']);
        if (!$usuari || (int)$usuari['blocked']===1
            || (int)$usuari['auth_version'] !== (int)($_SESSION['auth_version']??-1)
            || !hash_equals((string)($_SESSION['agent']??''),agentNavegador())) {
            revocarRecordatori();
            $_SESSION=[];
            session_regenerate_id(true);
        } elseif (time()-(int)($_SESSION['activitat']??0)>=2400
               || time()-(int)($_SESSION['inici']??0)>=28800) {
            // Si no hi ha recordatori, demanarem un nou inici de sessió.
            $_SESSION=[];
            session_regenerate_id(true);
        } else {
            // Mantenim el nom de perfil sincronitzat amb la base de dades.
            $_SESSION['nickname']=$usuari['nickname'];
        }
    }

    // Recuperem la sessió amb un token vàlid i no caducat, mai amb la contrasenya.
    $token=$_COOKIE[nomCookieRecordar()]??null;
    if (!isset($_SESSION['user_id']) && is_string($token) && preg_match('/^[a-f0-9]{64}$/D',$token)) {
        $q=connectarBD()->prepare('SELECT u.id,u.nickname,u.auth_version FROM remember_tokens r JOIN users u ON u.id=r.user_id WHERE r.token_hash=? AND r.expires_at>NOW() AND u.blocked=0');
        $q->execute([hash('sha256',$token)]);
        if ($u=$q->fetch()) autenticar($u);
        else revocarRecordatori();
    }
    if (isset($_SESSION['user_id'])) $_SESSION['activitat']=time();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token']=bin2hex(random_bytes(32));
}

function usuariId(): ?int { return isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null; }
function exigirUsuari(): int
{
    if (usuariId()===null) errorHttp(403);
    return usuariId();
}
function comprovarCSRF(): void
{
    $token=$_POST['csrf_token']??null;
    // hash_equals compara sense filtrar informació sobre el token secret.
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'],$token)) errorHttp(403);
}
function autenticar(array $usuari): void
{
    // Regenerem l'identificador abans de donar privilegis al navegador.
    session_regenerate_id(true);
    $_SESSION=['user_id'=>(int)$usuari['id'],'nickname'=>$usuari['nickname'],
        'auth_version'=>(int)$usuari['auth_version'],'agent'=>agentNavegador(),
        'inici'=>time(),'activitat'=>time(),'csrf_token'=>bin2hex(random_bytes(32)),
        'loginTries'=>0];
}
function tancarSessio(): void
{
    revocarRecordatori();
    $_SESSION=[];
    setcookie(session_name(),'',opcionsCookie(time()-3600));
    session_destroy();
}
function esAdmin(): bool
{
    if (usuariId()===null) return false;
    $q=connectarBD()->prepare('SELECT admin FROM users WHERE id=? AND blocked=0');
    $q->execute([usuariId()]);
    return (int)$q->fetchColumn()===1;
}
