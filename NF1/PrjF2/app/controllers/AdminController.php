<?php
// Autorització real al servidor, no només ocultació del menú.
$api=$accio!=='usuaris';
if ($api) header('Content-Type: application/json; charset=utf-8');
function respostaAdmin(int $codi,array $dades): void {
    http_response_code($codi); echo json_encode($dades,JSON_UNESCAPED_UNICODE); exit;
}
if (!esAdmin()) respostaAdmin(usuariId()===null?401:403,['error'=>'Accés no autoritzat']);
if ($accio==='usuaris') { require __DIR__.'/../../views/usuaris.vista.php'; return; }
if ($accio==='llistar-usuaris') {
    if ($_SERVER['REQUEST_METHOD']!=='GET') respostaAdmin(405,['error'=>'Mètode no permès']);
    // No exposem hashes ni tokens a la resposta JSON.
    respostaAdmin(200,['users'=>llistarUsuaris($pdo)]);
}
if ($_SERVER['REQUEST_METHOD']!=='POST') respostaAdmin(405,['error'=>'Mètode no permès']);
$token=$_POST['csrf_token']??null;
if (!is_string($token)||!hash_equals($_SESSION['csrf_token'],$token)) respostaAdmin(403,['error'=>'CSRF incorrecte']);
$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT,['options'=>['min_range'=>1]]);
if (!$id) respostaAdmin(400,['error'=>'ID incorrecte']);
// Segona barrera: ni tan sols un administrador pot eliminar un altre admin.
if (!eliminarUsuari($pdo,$id)) respostaAdmin(404,['error'=>'Usuari no eliminable']);
respostaAdmin(200,['success'=>true]);
