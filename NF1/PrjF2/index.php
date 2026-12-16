<?php
// Autor: Rasen Medina | PrjF2 — RAS Football.
// Preparem la sessió abans de qualsevol sortida HTML.
require_once __DIR__.'/app/session.php';
require_once __DIR__.'/database/connexio.php';
require_once __DIR__.'/app/funcions.php';
require_once __DIR__.'/app/models/ArticleModel.php';
require_once __DIR__.'/app/models/UserModel.php';
$accio = $_GET['accio'] ?? 'llistar';
try {
    iniciarSessio();
    $pdo = connectarBD();
    if (in_array($accio,['login','registre','logout'],true)) require __DIR__.'/app/controllers/AuthController.php';
    elseif (in_array($accio,['usuaris','llistar-usuaris','eliminar-usuari'],true)) require __DIR__.'/app/controllers/AdminController.php';
    else require __DIR__.'/app/controllers/ArticleController.php';
} catch (PDOException $e) {
    error_log('PrjF2 PDO: '.$e->getMessage()); http_response_code(500); exit('Error de base de dades.');
}
