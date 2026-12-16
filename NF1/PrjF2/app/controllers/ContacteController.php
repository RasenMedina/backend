<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Controlador de contacte
 * Descripció: Rep el formulari, valida els camps i envia correu per SMTP.
 */
require_once BASE_PATH.'/app/services/correu.php';
$dades=['nom'=>'','correu'=>'','missatge'=>''];
$errors=[];
$enviat=isset($_SESSION['contacte_enviat']);
unset($_SESSION['contacte_enviat']);
$errorEnviament='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    comprovarCSRF();
    foreach ($dades as $camp => $valor) $dades[$camp]=campPost($camp);
    $errors=validarFormulari($dades);
    if (!$errors) {
        // Les credencials provenen del mateix .env que la configuració de la BD.
        $config=['host'=>env('SMTP_HOST','smtp.gmail.com'),'port'=>env('SMTP_PORT','587'),
            'usuari'=>env('SMTP_USER'),'contrasenya'=>env('SMTP_PASSWORD'),'destinatari'=>env('SMTP_TO')];
        if ($config['usuari']===''||$config['contrasenya']===''||$config['destinatari']==='') {
            $errorEnviament='Falta configurar el servidor SMTP al fitxer local .env.';
        } elseif (enviarCorreu($dades,$config)) {
            $_SESSION['contacte_enviat']=true;
            redirigir('contacte');
        } else $errorEnviament='No ha estat possible enviar el correu.';
    }
}
require BASE_PATH.'/views/contacte.vista.php';
