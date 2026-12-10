<?php
// Autor: Rasen Medina | PrjF1 — RAS Football.
// Una sessió pròpia evita compartir l'autenticació amb les pràctiques anteriors.
function iniciarSessio(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    ini_set('session.use_strict_mode', '1');
    ini_set('session.gc_maxlifetime', '3600');
    // Separem també els fitxers de sessió dels altres projectes XAMPP.
    $dir = sys_get_temp_dir() . '/rasfootball_prjf1_sessions';
    if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) throw new RuntimeException('No es pot preparar la sessió.');
    session_save_path($dir);
    session_name('RASFOOTBALL');
    // La cookie només conté l'identificador, no la contrasenya.
    session_set_cookie_params(['lifetime'=>0, 'path'=>'/PractiquesPHP/Backend/NF1/PrjF1/',
        'httponly'=>true, 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off', 'samesite'=>'Lax']);
    session_start();
    // Caducitat per inactivitat: 40 minuts; cada petició renova el temps.
    if (isset($_SESSION['user_id']) && time() - ($_SESSION['activitat'] ?? 0) >= 2400) {
        $_SESSION = [];
        session_regenerate_id(true);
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
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', ['expires'=>time()-3600, 'path'=>$p['path'], 'secure'=>$p['secure'], 'httponly'=>true, 'samesite'=>'Lax']);
    session_destroy();
}
