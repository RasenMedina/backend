<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Punt d'entrada
 * Descripció: Inicialitza el projecte i envia la petició a l'encaminador.
 */

// No mostrem errors interns al navegador, però queden al registre d'Apache/PHP.
ini_set('display_errors', '0');
ini_set('log_errors', '1');
require __DIR__ . '/app/bootstrap.php';
ob_start(); // Permet netejar una resposta incompleta si hi ha una excepció.

try {
    // Els errors d'encaminament es poden mostrar fins i tot si MySQL està aturat.
    if (($_GET['accio']??'')==='error404') errorHttp(404);
    iniciarSessio();
    $pdo = connectarBD();
    require BASE_PATH . '/app/routes.php';
} catch (PDOException $e) {
    ob_clean();
    error_log('RAS Football BD: ' . $e->getMessage());
    errorHttp(503);
} catch (Throwable $e) {
    ob_clean();
    error_log('RAS Football: ' . $e->getMessage());
    errorHttp(500);
}
