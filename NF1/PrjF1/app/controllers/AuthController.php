<?php
// Autor: Rasen Medina | PrjF1 — RAS Football.
// El controlador valida les dades abans de consultar o modificar la BD.
function campPost(string $nom, bool $retallar = true): string {
    $valor = $_POST[$nom] ?? '';
    return is_string($valor) ? ($retallar ? trim($valor) : $valor) : '';
}
if ($accio === 'logout') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); exit('Mètode no permès.'); }
    comprovarCSRF(); tancarSessio(); header('Location: index.php', true, 303); exit;
}
if (usuariId() !== null) { header('Location: index.php'); exit; }
$email = $nickname = $nom = ''; $errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    comprovarCSRF();
    $email = campPost('email'); $password = campPost('password', false);
    $nickname = campPost('nickname'); $nom = campPost('nom');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email)>255) $errors[] = 'Correu no vàlid.';
    if ($accio === 'registre') {
        // Conservem les dades no sensibles; mai retornem les contrasenyes al formulari.
        if (!preg_match('/^[a-zA-Z0-9_]{8,20}$/D', $nickname)) $errors[] = 'Nom d’usuari: entre 8 i 20 lletres, xifres o guions baixos.';
        if ($nom === '' || mb_strlen($nom)>100) $errors[] = 'Introdueix el nom (màxim 100 caràcters).';
        if (strlen($password)<8 || strlen($password)>30 || !preg_match('/[a-zA-Z]/',$password) || !preg_match('/[0-9]/',$password) || strpos($password, "\0") !== false) $errors[] = 'Contrasenya: 8–30 bytes, almenys una lletra i una xifra.';
        if ($password !== campPost('password2', false)) $errors[] = 'Les contrasenyes no coincideixen.';
        if (!$errors && (buscarUsuari($pdo,$email) || nicknameExisteix($pdo,$nickname))) $errors[] = 'El correu o nom d’usuari ja està registrat.';
        if (!$errors) {
            try { registrarUsuari($pdo,$email,$nickname,$nom,$password); }
            catch (PDOException $e) { if ($e->getCode() !== '23000') throw $e; $errors[] = 'El compte ja existeix.'; }
            if (!$errors) { autenticar(buscarUsuari($pdo,$email)); header('Location: index.php',true,303); exit; }
        }
    } elseif (!$errors) {
        // No generem un hash nou al login: verify utilitza el salt del hash guardat.
        $usuari = buscarUsuari($pdo,$email);
        if (!$usuari || $usuari['social_provider'] !== '' || !password_verify($password,$usuari['password'])) $errors[] = 'Correu o contrasenya incorrectes.';
        else { autenticar($usuari); header('Location: index.php',true,303); exit; }
    }
}
require __DIR__ . '/../../views/auth.vista.php';
