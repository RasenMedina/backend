<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Error HTTP 503
 * Descripció: Missatge comprensible sense informació tècnica privada.
 */
$titolError = 'Servei no disponible';
$descripcioError = 'Comprova la connexió i la configuració de la base de dades.';
require BASE_PATH . '/errors/plantilla.php';
