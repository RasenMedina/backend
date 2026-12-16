<?php
// El servidor verifica el token amb Google; mai confia només en el checkbox.
function configuracioCaptcha(): array {
    $f=__DIR__.'/../config/config.php';
    return is_file($f)?require $f:['site_key'=>'','secret_key'=>''];
}
function captchaValid(array $config): bool {
    $token=$_POST['g-recaptcha-response']??'';
    if (!is_string($token)||$token===''||empty($config['secret_key'])||!function_exists('curl_init')) return false;
    // POST evita incloure la clau secreta a la URL. Timeout evita bloquejos llargs.
    $ch=curl_init('https://www.google.com/recaptcha/api/siteverify');
    curl_setopt_array($ch,[CURLOPT_POST=>true,CURLOPT_POSTFIELDS=>http_build_query(['secret'=>$config['secret_key'],'response'=>$token]),CURLOPT_RETURNTRANSFER=>true,CURLOPT_TIMEOUT=>8]);
    $res=curl_exec($ch); $status=curl_getinfo($ch,CURLINFO_HTTP_CODE); curl_close($ch);
    $data=is_string($res)?json_decode($res,true):null;
    return $status===200 && ($data['success']??false)===true;
}
