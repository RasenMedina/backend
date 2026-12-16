<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Controlador d'inici i catàleg
 * Descripció: Valida la cerca i recupera les dades de la pàgina principal.
 */
if ($_SERVER['REQUEST_METHOD']!=='GET') errorHttp(405);
require_once BASE_PATH.'/app/models/HomeModel.php';
require_once BASE_PATH.'/app/models/PreferenciesModel.php';

$cercaCataleg=is_string($_GET['search']??null)?mb_substr(trim($_GET['search']),0,150):'';
if ($accio==='cataleg') desarCerca($pdo,usuariId(),'cataleg',$cercaCataleg);
$historial=historialCerques($pdo,usuariId(),'cataleg');
$fitxesJugadors=obtenirFitxes($pdo,'jugadors',$cercaCataleg);
$fitxesEntrenadors=obtenirFitxes($pdo,'entrenadors',$cercaCataleg);
$debats=obtenirDebats($pdo);
require BASE_PATH.'/views/inici.vista.php';
