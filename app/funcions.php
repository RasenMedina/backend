<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Funcions comunes
 * Descripció: Escapament, formularis, enllaços, redireccions i errors.
 */

// Escapem només quan imprimim en HTML; els valors de la BD es mantenen originals.
function escapar(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function campPost(string $nom, bool $retallar = true): string
{
    $valor = $_POST[$nom] ?? '';
    return is_string($valor) ? ($retallar ? trim($valor) : $valor) : '';
}

// http_build_query codifica els paràmetres (incloent espais i caràcters especials).
// En una vista també cal escapar l'URL perquè sigui un atribut HTML segur.
function url(string $accio = 'inici', array $params = []): string
{
    return BASE_URL . 'index.php?' . http_build_query(['accio'=>$accio] + $params);
}

function redirigir(string $accio = 'inici', array $params = []): never
{
    header('Location: ' . url($accio,$params), true, 303);
    exit;
}

// El controlador no exposa la traça de PHP ni els errors SQL.
function errorHttp(int $codi): never
{
    http_response_code($codi);
    $codis = [403,404,405,500,503];
    if (!in_array($codi,$codis,true)) $codi = 500;
    require BASE_PATH . '/errors/error' . $codi . '.php';
    exit;
}

function contrasenyaValida(string $password): bool
{
    // Limitem els bytes abans del hash i no acceptem caràcters NUL.
    return strlen($password)>=8 && strlen($password)<=30
        && preg_match('/[a-zA-Z]/',$password) && preg_match('/[0-9]/',$password)
        && strpos($password,"\0")===false;
}
function nicknameValid(string $nom): bool
{
    return preg_match('/^[a-zA-Z0-9_]{8,20}$/D',$nom)===1;
}
