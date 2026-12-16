<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Proves bàsiques del projecte
 * Descripció: Verifica sintaxi, funcions comunes i, opcionalment, operacions PDO.
 */
if (PHP_SAPI!=='cli') { http_response_code(403); exit; }
require dirname(__DIR__).'/app/bootstrap.php';
$errors=0;
function prova(bool $resultat,string $nom): void
{
    global $errors;
    echo ($resultat?'[OK] ':'[ERROR] ').$nom.PHP_EOL;
    if (!$resultat) $errors++;
}

// El mateix PHP instal·lat al XAMPP revisa la sintaxi de cada fitxer.
$fitxers=[BASE_PATH.'/index.php'];
foreach (['app','config','database','views','errors','tools','tests','vendor-local'] as $dir) {
    $iterator=new RecursiveIteratorIterator(new RecursiveDirectoryIterator(BASE_PATH.'/'.$dir,FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $fitxer) if ($fitxer->isFile() && $fitxer->getExtension()==='php') $fitxers[]=$fitxer->getPathname();
}
foreach ($fitxers as $fitxer) {
    $sortida=[];
    exec(escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($fitxer).' 2>&1',$sortida,$codi);
    prova($codi===0,substr($fitxer,strlen(BASE_PATH)+1));
    if ($codi!==0) echo implode(PHP_EOL,$sortida).PHP_EOL;
}

prova(escapar('<script>')==='&lt;script&gt;','Escapament HTML');
prova(contrasenyaValida('Futbol2026') && !contrasenyaValida('abc'),'Validació de contrasenya');
prova(password_verify('Futbol2026',password_hash('Futbol2026',PASSWORD_DEFAULT)),'Hash i verificació');
prova(nicknameValid('jugador01') && !nicknameValid('nom curt'),'Validació nickname');
prova(str_contains(url('llistar',['search'=>'futbol & equip']),'futbol+%26+equip'),'Codificació URL');

if (in_array('--bdd',$argv,true)) {
    require_once BASE_PATH.'/app/models/ArticleModel.php';
    require_once BASE_PATH.'/app/models/HomeModel.php';
    require_once BASE_PATH.'/app/models/JugadorModel.php';
    require_once BASE_PATH.'/app/models/PreferenciesModel.php';
    $pdo=null;
    try {
        $pdo=connectarBD();
        prova(count(obtenirFitxes($pdo,'jugadors',''))>=3,'Fitxes de la portada');
        prova(count(obtenirFitxes($pdo,'entrenadors',''))>=3,'Fitxes d’entrenadors');
        prova(count(obtenirEquips())>0,'Equips disponibles');
        // La transacció acaba amb rollback: no queden els registres de prova.
        $pdo->beginTransaction();
        $sufix=bin2hex(random_bytes(5));
        $email='prova_'.$sufix.'@example.test';
        registrarUsuari($pdo,$email,'prova_'.$sufix,'Usuari de prova','Futbol2026');
        $usuari=buscarUsuari($pdo,$email);
        prova($usuari!==null && password_verify('Futbol2026',$usuari['password']),'Registre i hash desat');
        $id=(int)$usuari['id'];
        inserirArticle($pdo,'Prova '.$sufix,'Contingut de prova',$id);
        $articles=obtenirArticles($pdo,5,0,$id,'Prova','az');
        prova(count($articles)===1 && comptarArticles($pdo,$id,'Prova')===1,'INSERT, SELECT, COUNT, cerca i LIMIT');
        $article=(int)$articles[0]['id'];
        prova(articlePropi($pdo,$article,$id+1000000)===null,'Comprovació de propietat');
        editarArticle($pdo,$article,'Modificat','Prova',$id);
        prova(articlePropi($pdo,$article,$id)['titol']==='Modificat','UPDATE article');
        eliminarArticle($pdo,$article,$id);
        prova(comptarArticles($pdo,$id)===0,'DELETE article');
        desarPreferencies($pdo,$id,'za',10);
        prova((int)obtenirPreferencies($pdo,$id)['per_pagina']===10,'Preferències de compte');
        desarCerca($pdo,$id,'articles','Prova');
        prova(historialCerques($pdo,$id,'articles')===['Prova'],'Historial de cerca');
        $equip=(int)obtenirEquips()[0]['id'];
        $dades=['nom'=>'Jugador','cognoms'=>'Prova','dni'=>'TEST'.$sufix,'dorsal'=>10,'posicio'=>'Migcampista','equip_id'=>$equip];
        prova(inserirJugador($dades),'INSERT jugador');
        $jid=(int)$pdo->lastInsertId();
        $dades['dorsal']=11;
        prova(actualitzarJugador($jid,$dades) && (int)obtenirJugadorPerId($jid)['dorsal']===11,'UPDATE jugador');
        prova(eliminarJugador($jid) && obtenirJugadorPerId($jid)===false,'DELETE jugador');
        $pdo->rollBack();
        prova(true,'Rollback executat');
        $demo=buscarUsuari($pdo,'admin@rasfootball.test');
        if ($demo===null) echo "[PENDENT] Administrador demo: executa tools/crear-admin.php --demo".PHP_EOL;
        else prova((int)obtenirUsuari($pdo,(int)$demo['id'])['admin']===1,'Rol administrador demo');
    } catch (Throwable $e) {
        if ($pdo && $pdo->inTransaction()) $pdo->rollBack();
        prova(false,'Proves PDO: '.$e->getMessage());
    }
}
echo $errors===0?"Proves completades sense errors.\n":"Errors detectats: $errors\n";
exit($errors===0?0:1);
