<?php
// Autor: Rasen Medina | PrjF2 — RAS Football.
// Una sessió pròpia evita compartir l'autenticació amb les pràctiques anteriors.
require_once __DIR__.'/../database/connexio.php';
require_once __DIR__.'/models/UserModel.php';
const RUTA_COOKIE = '/PractiquesPHP/Backend/NF1/PrjF2/';
const COOKIE_RECORDAR = 'ras_prjf2_remember';
function esHttps(): bool { return !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'; }
// El navegador conserva el token; MySQL només en conserva el hash SHA-256.
function cookieRecordar(string $token, int $caducitat): void {
    setcookie(COOKIE_RECORDAR,$token,['expires'=>$caducitat,'path'=>RUTA_COOKIE,'secure'=>esHttps(),'httponly'=>true,'samesite'=>'Lax']);
}
function recordarUsuari(PDO $pdo,int $id): void {
    $token = bin2hex(random_bytes(32));
    $q=$pdo->prepare('INSERT INTO remember_tokens(user_id,token_hash,expires_at) VALUES (?,?,DATE_ADD(NOW(), INTERVAL 30 DAY))');
    $q->execute([$id,hash('sha256',$token)]);
    cookieRecordar($token,time()+30*86400);
}
function revocarRecordatori(): void {
    $token=$_COOKIE[COOKIE_RECORDAR]??null;
    if (is_string($token)) {
        $q=connectarBD()->prepare('DELETE FROM remember_tokens WHERE token_hash=?');
        $q->execute([hash('sha256',$token)]);
    }
    cookieRecordar('',time()-3600); unset($_COOKIE[COOKIE_RECORDAR]);
}
function iniciarSessio(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', '3600');
    // Separem també els fitxers de sessió dels altres projectes XAMPP.
    $dir = sys_get_temp_dir() . '/rasfootball_prjf2_sessions';
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) throw new RuntimeException('No es pot preparar la sessió.');
    session_save_path($dir);
    session_name('RASFOOTBALLF2');
    // La cookie només conté l'identificador, no la contrasenya.
    session_set_cookie_params(['lifetime'=>0, 'path'=>RUTA_COOKIE,
        'httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite'=>'Lax']);
    session_start();
    // Caducitat per inactivitat: 40 minuts; cada petició renova el temps.
    if (isset($_SESSION['user_id']) && time() - ($_SESSION['activitat'] ?? 0) >= 2400) {
        $_SESSION = [];
        session_regenerate_id(true);
    }
    // Comprovem que el compte encara existeix; els permisos no es confien a la cookie.
    if (isset($_SESSION['user_id'])) {
        $q=connectarBD()->prepare('SELECT id FROM users WHERE id=?'); $q->execute([$_SESSION['user_id']]);
        if (!$q->fetchColumn()) { $_SESSION=[]; session_regenerate_id(true); }
    }
    $token=$_COOKIE[COOKIE_RECORDAR]??null;
    if (!isset($_SESSION['user_id']) && is_string($token) && preg_match('/^[a-f0-9]{64}$/D',$token)) {
        $q=connectarBD()->prepare('SELECT u.id,u.nickname FROM remember_tokens r JOIN users u ON u.id=r.user_id WHERE r.token_hash=? AND r.expires_at>NOW()');
        $q->execute([hash('sha256',$token)]);
        if ($u=$q->fetch()) autenticar($u);
        else cookieRecordar('',time()-3600);
    }
    if (isset($_SESSION['user_id'])) $_SESSION['activitat'] = time();
    if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function usuariId(): ?int { return isset($_SESSION['user_id']) ? (int) $_SESSION['user_id'] : null; }
function exigirUsuari(): int {
    // Comprovació al servidor, també si algú escriu directament la URL.
    if (usuariId() === null) { http_response_code(403); exit('Cal iniciar sessió.'); }
    return usuariId();
}
function comprovarCSRF(): void {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        http_response_code(403); exit('Petició no vàlida.');
    }
}
function autenticar(array $usuari): void {
    // Canviem l'identificador per evitar la fixació de sessió.
    session_regenerate_id(true);
    $_SESSION = ['user_id'=>(int)$usuari['id'], 'nickname'=>$usuari['nickname'],
        'activitat'=>time(), 'csrf_token'=>bin2hex(random_bytes(32))];
}
function tancarSessio(): void {
    revocarRecordatori();
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires'=>time()-3600, 'path'=>$p['path'], 'secure'=>$p['secure'], 'httponly'=>true, 'samesite'=>'Lax']);
    session_destroy();
}

// Consultem el rol actual a la BD, no una dada enviada pel navegador.
function esAdmin(): bool {
    if (usuariId()===null) return false;
    $q=connectarBD()->prepare('SELECT admin FROM users WHERE id=?'); $q->execute([usuariId()]);
    return (int)$q->fetchColumn()===1;
}
