<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Error HTTP 500
 * Descripció: Missatge comprensible sense informació tècnica privada.
 */
$titolError = 'Error intern';
$descripcioError = 'No hem pogut completar la petició.';
require BASE_PATH . '/errors/plantilla.php';
