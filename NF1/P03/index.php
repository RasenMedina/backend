<?php
// Autor: Rasen Medina | Punt d'entrada de la P03.
// La sessió ha d'estar activa abans de generar HTML o redirigir.
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
require_once __DIR__ . '/database/connexio.php';
require_once __DIR__ . '/app/funcions.php';
require_once __DIR__ . '/app/models/ArticleModel.php';
require __DIR__ . '/app/controllers/ArticleController.php';
