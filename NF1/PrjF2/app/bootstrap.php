<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Inicialització de l'aplicació
 * Descripció: Defineix les rutes de disc i navegador i carrega les dependències.
 */

// BASE_PATH és una ruta de disc, independent del directori de treball de PHP.
define('BASE_PATH', dirname(__DIR__));
// BASE_URL és la ruta web del directori on es troba index.php. No depèn del nom de la carpeta.
$script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/index.php');
define('BASE_URL', PHP_SAPI === 'cli' ? '/' : rtrim(dirname($script), '/.') . '/');

require_once BASE_PATH . '/config/env.php';
require_once BASE_PATH . '/app/funcions.php';
require_once BASE_PATH . '/database/connexio.php';
require_once BASE_PATH . '/app/models/UserModel.php';
require_once BASE_PATH . '/app/session.php';
