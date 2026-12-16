<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: reCAPTCHA v2
 * Descripció: Verifica al servidor el token d'un sol ús rebut del navegador.
 */

function configuracioCaptcha(): array
{
    return ['site_key'=>env('RECAPTCHA_SITE_KEY'),'secret_key'=>env('RECAPTCHA_SECRET_KEY'),
        'hostname'=>env('RECAPTCHA_HOSTNAME','localhost')];
}
function captchaValid(array $config): bool
{
    $token=$_POST['g-recaptcha-response']??'';
    if (!is_string($token)||$token===''||strlen($token)>8192||empty($config['secret_key'])||!function_exists('curl_init')) return false;
    // La clau secreta només viatja del servidor PHP a Google, per HTTPS.
    $ch=curl_init('https://www.google.com/recaptcha/api/siteverify');
    if ($ch===false) return false;
    curl_setopt_array($ch,[
        CURLOPT_POST=>true,
        CURLOPT_POSTFIELDS=>http_build_query(['secret'=>$config['secret_key'],'response'=>$token]),
        CURLOPT_RETURNTRANSFER=>true,CURLOPT_CONNECTTIMEOUT=>5,CURLOPT_TIMEOUT=>10,
        CURLOPT_SSL_VERIFYPEER=>true,CURLOPT_SSL_VERIFYHOST=>2,
    ]);
    $res=curl_exec($ch);
    $status=curl_getinfo($ch,CURLINFO_HTTP_CODE);
    curl_close($ch);
    $data=is_string($res)?json_decode($res,true):null;
    // Si Google no respon, el token és fals/caducat o el domini no coincideix, no autoritzem.
    return $status===200 && is_array($data) && ($data['success']??false)===true
        && ($data['hostname']??'')===$config['hostname'];
}
