<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Controlador d'autenticació
 * Descripció: Valida registre i login, controla intents fallits i tanca sessió.
 */
if ($accio==='logout') {
    if ($_SERVER['REQUEST_METHOD']!=='POST') errorHttp(405);
    comprovarCSRF();
    tancarSessio();
    redirigir();
}
if (usuariId()!==null) redirigir('perfil');
require_once BASE_PATH.'/app/services/captcha.php';
$captchaConfig=configuracioCaptcha();
$email=$nickname=$nom='';
$errors=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    comprovarCSRF();
    // Recuperem primer els camps perquè es conservin quan hi hagi errors.
    $email=campPost('email'); $password=campPost('password',false);
    $nickname=campPost('nickname'); $nom=campPost('nom');

    if ($accio==='login' && ($_SESSION['loginTries']??0)>=3 && !captchaValid($captchaConfig)) {
        $errors[]='Completa un reCAPTCHA vàlid abans de continuar.';
    } else {
        if (!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($email)>255) $errors[]='Correu no vàlid.';
        if ($accio==='registre') {
            if (!nicknameValid($nickname)) $errors[]='Nom d’usuari: 8–20 lletres, xifres o guions baixos.';
            if ($nom===''||mb_strlen($nom)>100) $errors[]='Nom complet obligatori (màxim 100 caràcters).';
            if (!contrasenyaValida($password)) $errors[]='Contrasenya: 8–30 bytes, almenys una lletra i una xifra.';
            if ($password!==campPost('password2',false)) $errors[]='Les contrasenyes no coincideixen.';
            if (campPost('termes')!=='1') $errors[]='Cal acceptar les condicions d’ús del projecte.';
            if (!$errors && (buscarUsuari($pdo,$email)||nicknameExisteix($pdo,$nickname))) $errors[]='El correu o nom d’usuari ja està registrat.';
            if (!$errors) {
                try { registrarUsuari($pdo,$email,$nickname,$nom,$password); }
                catch (PDOException $e) {
                    if ($e->getCode()!=='23000') throw $e;
                    $errors[]='El compte ja existeix.';
                }
                if (!$errors) {
                    revocarRecordatori();
                    autenticar(buscarUsuari($pdo,$email));
                    redirigir();
                }
            }
        } else {
            // Missatge genèric: no informem si el correu existeix o si està bloquejat.
            $usuari=$errors?null:buscarUsuari($pdo,$email);
            if (!$usuari || (int)$usuari['blocked']===1 || $usuari['social_provider']!==''
                || strlen($password)>1024 || strpos($password,"\0")!==false || !password_verify($password,$usuari['password'])) {
                $errors=['Correu o contrasenya incorrectes.'];
                $_SESSION['loginTries']=min(100,($_SESSION['loginTries']??0)+1);
            } else {
                // Inici correcte: regenerem la sessió, reiniciem intents i generem recordatori si s'ha marcat.
                revocarRecordatori();
                autenticar($usuari);
                if (campPost('remember')==='1') recordarUsuari($pdo,(int)$usuari['id']);
                redirigir();
            }
        }
    }
}
$captchaNecessari=($_SESSION['loginTries']??0)>=3;
require BASE_PATH.'/views/auth.vista.php';
