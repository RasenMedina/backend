<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Encaminador
 * Descripció: Associa accions conegudes amb els controladors corresponents.
 */

// No fem require d'una ruta que prové de GET: utilitzem una llista tancada.
$accio = $_GET['accio'] ?? (isset($_GET['search']) || isset($_GET['pagina']) ? 'llistar' : 'inici');
$rutes = [
    'inici'=>'HomeController', 'cataleg'=>'HomeController',
    'login'=>'AuthController', 'registre'=>'AuthController', 'logout'=>'AuthController',
    'llistar'=>'ArticleController', 'crear'=>'ArticleController',
    'editar'=>'ArticleController', 'eliminar'=>'ArticleController',
    // El llistat és una vista PHP; les altres tres rutes reben formularis POST.
    'usuaris'=>'AdminController',
    'eliminar-usuari'=>'AdminController','canviar-rol'=>'AdminController','bloquejar-usuari'=>'AdminController',
    'perfil'=>'PerfilController','contrasenya'=>'PerfilController','avatar'=>'PerfilController',
    'jugadors'=>'JugadorController','contacte'=>'ContacteController',
    'google'=>'SocialController',
];
if (!is_string($accio) || !isset($rutes[$accio])) errorHttp(404);
if (!in_array($_SERVER['REQUEST_METHOD'],['GET','POST'],true)) errorHttp(405);
require BASE_PATH . '/app/controllers/' . $rutes[$accio] . '.php';
