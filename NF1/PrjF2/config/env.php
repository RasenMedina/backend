<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Variables d'entorn
 * Descripció: Llegeix la configuració privada sense incloure-la al repositori.
 */

// INI_SCANNER_RAW conserva els valors com a text (inclosa la contrasenya).
// El format acceptat és CLAU="valor". No executem el contingut com a PHP.
function env(string $clau, string $defecte = ''): string
{
    static $valors = null;
    if ($valors === null) {
        $fitxer = BASE_PATH . '/.env';
        $valors = is_file($fitxer) ? @parse_ini_file($fitxer, false, INI_SCANNER_RAW) : [];
        if ($valors === false) {
            throw new RuntimeException('Format de configuració incorrecte.');
        }
    }
    // Les variables reals del servidor tenen prioritat sobre el fitxer local.
    $valor = getenv($clau);
    return $valor !== false ? $valor : (string) ($valors[$clau] ?? $defecte);
}
