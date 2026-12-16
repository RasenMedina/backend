<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Autenticació social opcional
 * Descripció: Inicia sessió amb Google mitjançant HybridAuth, sense fusionar comptes automàticament.
 */

// Només activem la ruta quan s'ha instal·lat la dependència i configurat el proveïdor.
if ($_SERVER['REQUEST_METHOD']!=='GET') errorHttp(405);
if (usuariId()!==null) redirigir('perfil');
if (!is_file(BASE_PATH.'/vendor/autoload.php') || env('GOOGLE_CLIENT_ID')==='' ||
    env('GOOGLE_CLIENT_SECRET')==='' || env('GOOGLE_CALLBACK')==='') errorHttp(503);
require_once BASE_PATH.'/vendor/autoload.php';

try {
    // HybridAuth gestiona el flux OAuth, inclosa la comprovació de l'estat (state).
    // GOOGLE_CALLBACK ha de coincidir exactament amb l'URI autoritzat a Google.
    $google=new \Hybridauth\Provider\Google([
        'callback'=>env('GOOGLE_CALLBACK'),
        'keys'=>['id'=>env('GOOGLE_CLIENT_ID'),'secret'=>env('GOOGLE_CLIENT_SECRET')],
        'scope'=>'openid email profile',
    ]);
    $google->authenticate();
    $perfil=$google->getUserProfile();
    // L'identificador estable del proveïdor és la identitat, no el nom ni l'email.
    $sub=(string)$perfil->identifier;
    $email=(string)$perfil->email;
    $verificat=(string)$perfil->emailVerified;
    $google->disconnect(); // No conservem access tokens de Google.
    if ($sub===''||strlen($sub)>191||strlen($email)>255||!filter_var($email,FILTER_VALIDATE_EMAIL)
        || strcasecmp($verificat,$email)!==0) throw new RuntimeException('Correu de Google no verificat.');
    $usuari=buscarUsuariSocial($pdo,$sub);
    if (!$usuari) {
        // Si ja existeix un compte local amb aquest correu, NO el vinculem només per coincidència.
        if (buscarUsuari($pdo,$email)) throw new RuntimeException('Compte existent: entra amb el mètode original.');
        $nom=mb_substr(trim((string)$perfil->displayName),0,100);
        crearUsuariSocial($pdo,$sub,$email,$nom!==''?$nom:$email);
        $usuari=buscarUsuariSocial($pdo,$sub);
    }
    if (!$usuari || (int)$usuari['blocked']===1) throw new RuntimeException('Compte no disponible.');
    revocarRecordatori();
    autenticar($usuari);
    redirigir();
} catch (Throwable $e) {
    // No mostrem missatges del proveïdor ni tokens al navegador.
    $_SESSION['social_error']='No s’ha pogut accedir amb Google. Si ja tens un compte, entra amb el mètode original.';
    redirigir('login');
}
