<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Model de la portada
 * Descripció: Consulta el catàleg de fitxes editorials i els debats públics.
 */
function obtenirFitxes(PDO $pdo,string $tipus,string $cerca): array
{
    // LIKE cerca per nom, descripció o dades (p. ex. nacionalitat i clubs).
    $q=$pdo->prepare('SELECT * FROM featured_profiles WHERE tipus=? AND (titol LIKE ? OR descripcio LIKE ? OR dades LIKE ?) ORDER BY id');
    $patro='%'.$cerca.'%';
    $q->execute([$tipus,$patro,$patro,$patro]);
    return $q->fetchAll();
}
function obtenirDebats(PDO $pdo): array
{
    return $pdo->query('SELECT id,titol,cos FROM articles ORDER BY creat_at DESC,id DESC LIMIT 5')->fetchAll();
}
