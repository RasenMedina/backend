<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Administració de comptes
 * Descripció: Autoritza les peticions AJAX de llistat, eliminació, rols i bloqueig.
 */
function respostaAdmin(int $codi,array $dades): never
{
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    http_response_code($codi);
    echo json_encode($dades,JSON_UNESCAPED_UNICODE);
    exit;
}
if (!esAdmin()) {
    if ($accio==='usuaris') errorHttp(403);
    respostaAdmin(usuariId()===null?401:403,['error'=>'Accés no autoritzat.']);
}
if ($accio==='usuaris') {
    if ($_SERVER['REQUEST_METHOD']!=='GET') errorHttp(405);
    require BASE_PATH.'/views/usuaris.vista.php'; return;
}
if ($accio==='llistar-usuaris') {
    if ($_SERVER['REQUEST_METHOD']!=='GET') respostaAdmin(405,['error'=>'Mètode no permès.']);
    respostaAdmin(200,['users'=>llistarUsuaris($pdo),'actual'=>usuariId()]);
}
if ($_SERVER['REQUEST_METHOD']!=='POST') respostaAdmin(405,['error'=>'Mètode no permès.']);
$token=$_POST['csrf_token']??null;
if (!is_string($token)||!hash_equals($_SESSION['csrf_token'],$token)) respostaAdmin(403,['error'=>'CSRF incorrecte.']);
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id || $id===usuariId()) respostaAdmin(400,['error'=>'ID incorrecte o operació sobre el teu propi compte.']);
if ($accio==='eliminar-usuari') {
    if (!eliminarUsuari($pdo,$id)) respostaAdmin(404,['error'=>'Usuari no eliminable.']);
} else {
    $valor=campPost('valor');
    if (!in_array($valor,['0','1'],true)) respostaAdmin(400,['error'=>'Valor incorrecte.']);
    if (!canviarEstatUsuari($pdo,$id,$accio==='canviar-rol'?'admin':'blocked',(int)$valor,usuariId())) {
        respostaAdmin(409,['error'=>'No es pot modificar aquest compte.']);
    }
}
respostaAdmin(200,['success'=>true]);
