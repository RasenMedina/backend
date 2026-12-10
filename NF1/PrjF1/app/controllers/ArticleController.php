<?php
// Autor: Rasen Medina | PrjF1 — RAS Football.
// Separem les accions de lectura de les que modifiquen la base de dades.
if (!in_array($accio,['llistar','crear','editar','eliminar'],true)) { http_response_code(404); exit('Acció no vàlida.'); }
$uid=usuariId(); $titol=$cos=''; $errors=[]; $id=0;
if ($accio !== 'llistar') {
    $uid=exigirUsuari();
    if ($accio !== 'crear') {
        $id=filter_var($_GET['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
        // No confiem en l'identificador rebut per GET: cal comprovar el propietari.
        $article=$id ? articlePropi($pdo,$id,$uid) : null;
        if (!$article) { http_response_code(404); exit('Article no disponible.'); }
        $titol=$article['titol']; $cos=$article['cos'];
    }
    if ($accio==='eliminar' && $_SERVER['REQUEST_METHOD']!=='POST') { http_response_code(405); exit('Mètode no permès.'); }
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
        if (!$errors) { $_SESSION['missatge']='Operació correcta!'; header('Location: index.php',true,303); exit; }
    }
    require __DIR__.'/../../views/crear.vista.php'; return;
}
// Una llista buida és vàlida, especialment quan l'usuari acaba de registrar-se.
$totalArticles=comptarArticles($pdo,$uid); $perPagina=5;
$totalPagines=max(1,(int)ceil($totalArticles/$perPagina));
$pagina=filter_var($_GET['pagina']??1,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
$pagina=$pagina===false?1:min($pagina,$totalPagines);
$articles=obtenirArticles($pdo,$perPagina,($pagina-1)*$perPagina,$uid);
$missatge=$_SESSION['missatge']??''; unset($_SESSION['missatge']);
require __DIR__.'/../../views/articles.vista.php';
