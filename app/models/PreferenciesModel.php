<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Preferències i cerques
 * Descripció: Desa la configuració i l'historial dels usuaris autenticats.
 */
function obtenirPreferencies(PDO $pdo,int $id): array
{
    $q=$pdo->prepare('SELECT ordre,per_pagina FROM user_settings WHERE user_id=?');
    $q->execute([$id]); return $q->fetch() ?: [];
}
function desarPreferencies(PDO $pdo,int $id,string $ordre,int $perPagina): void
{
    $q=$pdo->prepare('INSERT INTO user_settings(user_id,ordre,per_pagina) VALUES (?,?,?) ON DUPLICATE KEY UPDATE ordre=VALUES(ordre),per_pagina=VALUES(per_pagina)');
    $q->execute([$id,$ordre,$perPagina]);
}
function historialCerques(PDO $pdo,?int $id,string $tipus): array
{
    if ($id===null) return $_SESSION['cerques'][$tipus]??[];
    $q=$pdo->prepare('SELECT terme FROM search_history WHERE user_id=? AND tipus=? ORDER BY id DESC LIMIT 10');
    $q->execute([$id,$tipus]); return $q->fetchAll(PDO::FETCH_COLUMN);
}
function desarCerca(PDO $pdo,?int $id,string $tipus,string $cerca): void
{
    if ($cerca==='') return;
    if ($id===null) {
        // El visitant anònim conserva l'historial només a la seva sessió.
        $anterior=historialCerques($pdo,null,$tipus);
        $_SESSION['cerques'][$tipus]=array_slice(array_values(array_unique(array_merge([$cerca],$anterior))),0,10);
        return;
    }
    $historial=historialCerques($pdo,$id,$tipus);
    if (($historial[0]??null)===$cerca) return; // recarregar no duplica l'última cerca.
    $q=$pdo->prepare('INSERT INTO search_history(user_id,tipus,terme) VALUES (?,?,?)');
    $q->execute([$id,$tipus,$cerca]);
    // Conservem com a màxim cinquanta entrades de cada tipus.
    $q=$pdo->prepare('SELECT id FROM search_history WHERE user_id=? AND tipus=? ORDER BY id DESC LIMIT 1 OFFSET 49');
    $q->execute([$id,$tipus]);
    $llindar=$q->fetchColumn();
    if ($llindar!==false) {
        $q=$pdo->prepare('DELETE FROM search_history WHERE user_id=? AND tipus=? AND id<?');
        $q->execute([$id,$tipus,$llindar]);
    }
}
