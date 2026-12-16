<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Error HTTP 405
 * Descripció: Missatge comprensible sense informació tècnica privada.
 */
$titolError = 'Mètode no permès';
$descripcioError = 'Aquesta operació no admet el mètode de la petició.';
require BASE_PATH . '/errors/plantilla.php';
