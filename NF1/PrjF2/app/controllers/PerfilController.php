<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Controlador del perfil
 * Descripció: Permet modificar dades pròpies, avatar i contrasenya.
 */
$id=exigirUsuari();
$usuari=obtenirUsuari($pdo,$id);
if (!$usuari) errorHttp(403);
// El navegador rep una imatge, no una ruta d'arxiu que pugui executar codi.
if ($accio==='avatar') {
    if ($_SERVER['REQUEST_METHOD']!=='GET') errorHttp(405);
    $imatge=obtenirAvatar($pdo,$id);
    if (!$imatge || !in_array($imatge['image_mime'],['image/png','image/jpeg','image/webp'],true)) errorHttp(404);
    header('Content-Type: '.$imatge['image_mime']);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, no-store');
    echo $imatge['image_profile'];
    exit;
}
$errors=[];
$missatge=$_SESSION['perfil_missatge']??'';
unset($_SESSION['perfil_missatge']);
$nickname=$usuari['nickname']; $nom=$usuari['fullname'];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    comprovarCSRF();
    if ($accio==='contrasenya') {
        $actual=campPost('actual',false);
        $nova=campPost('nova',false);
        if ($usuari['social_provider']!=='') $errors[]='Aquest compte gestiona la contrasenya al proveïdor extern.';
        elseif (strlen($actual)>1024 || strpos($actual,"\0")!==false || !password_verify($actual,$usuari['password'])) $errors[]='La contrasenya actual no és correcta.';
        if (!contrasenyaValida($nova)) $errors[]='La nova contrasenya ha de tenir 8–30 bytes, una lletra i una xifra.';
        if ($nova!==campPost('repetir',false)) $errors[]='Les contrasenyes no coincideixen.';
        if (!$errors && modificarContrasenya($pdo,$id,$nova,$usuari['password'])) {
            // Invalidem altres sessions mitjançant auth_version. Oblidem també la cookie local.
            revocarRecordatori();
            autenticar(obtenirUsuari($pdo,$id));
            $_SESSION['perfil_missatge']='Contrasenya modificada. Els altres recordatoris han caducat.';
            redirigir('perfil');
        } elseif (!$errors) $errors[]='El compte ha canviat. Torna a provar-ho.';
    } else {
        $nickname=campPost('nickname'); $nom=campPost('nom');
        if (!nicknameValid($nickname)) $errors[]='Nom d’usuari: 8–20 lletres, xifres o guions baixos.';
        elseif (nicknameExisteix($pdo,$nickname,$id)) $errors[]='Aquest nom d’usuari ja existeix.';
        if ($nom===''||mb_strlen($nom)>100) $errors[]='Nom complet obligatori (màxim 100 caràcters).';
        $imatge=null; $fitxer=$_FILES['avatar']??null;
        if ($fitxer!==null && ($fitxer['error']??UPLOAD_ERR_NO_FILE)!==UPLOAD_ERR_NO_FILE) {
            // Validem el contingut i la mida al servidor, no el nom ni el MIME del navegador.
            if (($fitxer['error']??null)!==UPLOAD_ERR_OK || !is_string($fitxer['tmp_name']??null)
                || !is_uploaded_file($fitxer['tmp_name']) || $fitxer['size']>2*1024*1024) {
                $errors[]='Imatge no vàlida (màxim 2 MB).';
            } else {
                $info=@getimagesize($fitxer['tmp_name']);
                $mime=(new finfo(FILEINFO_MIME_TYPE))->file($fitxer['tmp_name']);
                if (!$info || $info[0]>3000 || $info[1]>3000 || $info['mime']!==$mime
                    || !in_array($mime,['image/png','image/jpeg','image/webp'],true)) $errors[]='Només PNG, JPEG o WebP de fins a 3000 × 3000 píxels.';
                else {
                    $bytes=file_get_contents($fitxer['tmp_name']);
                    if ($bytes===false) $errors[]='No s’ha pogut llegir la imatge.';
                    else $imatge=['bytes'=>$bytes,'mime'=>$mime];
                }
            }
        }
        if (!$errors) {
            try { modificarPerfil($pdo,$id,$nickname,$nom,$imatge,campPost('treure')==='1'); }
            catch (PDOException $e) {
                if ($e->getCode()!=='23000') throw $e;
                $errors[]='El nom d’usuari ja existeix.';
            }
            if (!$errors) {
                $_SESSION['nickname']=$nickname;
                $_SESSION['perfil_missatge']='Perfil actualitzat correctament.';
                redirigir('perfil');
            }
        }
    }
}
require BASE_PATH.'/views/perfil.vista.php';
