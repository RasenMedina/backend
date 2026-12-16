<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Controlador d’articles
 * Descripció: Gestiona CRUD propi, ordenació, paginació, preferències i cerca.
 */
require_once BASE_PATH.'/app/models/ArticleModel.php';
require_once BASE_PATH.'/app/models/PreferenciesModel.php';
// Separem les accions de lectura de les que modifiquen la base de dades.
if (!in_array($accio,['llistar','crear','editar','eliminar'],true)) { errorHttp(404); }
$uid=usuariId(); $titol=$cos=''; $errors=[]; $id=0;
if ($accio !== 'llistar') {
    $uid=exigirUsuari();
    if ($accio !== 'crear') {
        $id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        // No confiem en l'identificador rebut per GET: cal comprovar el propietari.
        $article=$id ? articlePropi($pdo,$id,$uid) : null;
        if (!$article) { errorHttp(404); }
        $titol=$article['titol']; $cos=$article['cos'];
    }
    if ($accio==='eliminar' && $_SERVER['REQUEST_METHOD']!=='POST') { errorHttp(405); }
    if ($_SERVER['REQUEST_METHOD']==='POST') {
        comprovarCSRF();
        if ($accio==='eliminar') eliminarArticle($pdo,$id,$uid);
        else {
            $titol=is_string($_POST['titol']??null)?trim($_POST['titol']):'';
            $cos=is_string($_POST['cos']??null)?trim($_POST['cos']):'';
            if ($titol==='' || mb_strlen($titol)>150) $errors['titol']='Títol obligatori (màxim 150 caràcters).';
            if ($cos==='' || mb_strlen($cos)>10000) $errors['cos']='Cos obligatori (màxim 10.000 caràcters).';
            if (!$errors) {
                if ($accio==='crear') inserirArticle($pdo,$titol,$cos,$uid);
                else editarArticle($pdo,$id,$titol,$cos,$uid);
            }
        }
        if (!$errors) { $_SESSION['missatge']='Operació correcta!'; redirigir('llistar'); }
    }
    require BASE_PATH.'/views/crear.vista.php'; return;
}
// Ordre de prioritat: POST vàlid > preferències del compte > cookie > defecte.
function preferencia(string $nom,array $opcions,string $defecte,?string $desada): string
{
    // La cookie té un nom específic per instal·lació i no conté informació privada.
    $cookie='ras_'.$nom.'_'.substr(hash('sha256',BASE_URL),0,8);
    $valor=$_POST[$nom]??$desada??$_COOKIE[$cookie]??$defecte;
    if (!is_string($valor)||!in_array($valor,$opcions,true)) $valor=$defecte;
    if (isset($_POST[$nom])) setcookie($cookie,$valor,opcionsCookie(time()+86400*365));
    return $valor;
}
if ($_SERVER['REQUEST_METHOD']==='POST') comprovarCSRF();
$preferencies=$uid===null?[]:obtenirPreferencies($pdo,$uid);
$ordre=preferencia('orderBy',['date-desc','date-asc','az','za'],'date-desc',$preferencies['ordre']??null);
$perPagina=(int)preferencia('postsPerPage',['5','10','20'],'5',isset($preferencies['per_pagina'])?(string)$preferencies['per_pagina']:null);
$cerca=is_string($_GET['search']??null)?mb_substr(trim($_GET['search']),0,150):'';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    // POST/Redirect/GET evita repetir el formulari. Les cookies s'enviaran al nou GET.
    if ($uid!==null) desarPreferencies($pdo,$uid,$ordre,$perPagina);
    redirigir('llistar',['search'=>$cerca]);
}
if (!isset($_GET['pagina'])) desarCerca($pdo,$uid,'articles',$cerca);
$historial=historialCerques($pdo,$uid,'articles');
$totalArticles=comptarArticles($pdo,$uid,$cerca);
$totalPagines=max(1,(int)ceil($totalArticles/$perPagina));
$pagina=filter_var($_GET['pagina']??1,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$pagina=$pagina===false?1:min($pagina,$totalPagines);
$articles=obtenirArticles($pdo,$perPagina,($pagina-1)*$perPagina,$uid,$cerca,$ordre);
$missatge=$_SESSION['missatge']??''; unset($_SESSION['missatge']);
require BASE_PATH.'/views/articles.vista.php';
