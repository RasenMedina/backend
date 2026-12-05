<?php
// Autor: Rasen Medina | Model: només accés a dades.
function comptarArticles(PDO $pdo): int
{
    // COUNT(*) compta totes les files, no només les de la pàgina actual.
    $consulta = $pdo->query('SELECT COUNT(*) FROM articles');
    return (int) $consulta->fetchColumn();
}
function obtenirArticles(PDO $pdo, int $limit, int $offset): array
{
    // ORDER BY id garanteix un ordre determinista: els més nous primer.
    $consulta = $pdo->prepare('SELECT id, titol, cos FROM articles ORDER BY id DESC LIMIT :limit OFFSET :offset');
    // LIMIT i OFFSET han de ser enters, no cadenes.
    $consulta->bindValue(':limit', $limit, PDO::PARAM_INT);
    $consulta->bindValue(':offset', $offset, PDO::PARAM_INT);
    $consulta->execute();
    return $consulta->fetchAll();
}
function inserirArticle(PDO $pdo, string $titol, string $cos): bool
{
    // Els paràmetres separen les dades de les instruccions SQL.
    $consulta = $pdo->prepare('INSERT INTO articles (titol, cos) VALUES (:titol, :cos)');
    return $consulta->execute(['titol' => $titol, 'cos' => $cos]);
}
