<?php
// Autor: Rasen Medina | PrjF1 — RAS Football.
// Preparem la sessió abans de qualsevol sortida HTML.
require_once __DIR__.'/app/session.php'; iniciarSessio();
require_once __DIR__.'/database/connexio.php';
require_once __DIR__.'/app/funcions.php';
require_once __DIR__.'/app/models/ArticleModel.php';
require_once __DIR__.'/app/models/UserModel.php';
$accio = $_GET['accio'] ?? 'llistar';
try {
    $pdo = connectarBD();
    if (in_array($accio,['login','registre','logout'],true)) require __DIR__.'/app/controllers/AuthController.php';
    else require __DIR__.'/app/controllers/ArticleController.php';
} catch (PDOException $e) {
    error_log('PrjF1 PDO: '.$e->getMessage()); http_response_code(500); exit('Error de base de dades.');
}
