<?php
// Autor: Rasen Medina | PrjF1 — RAS Football.
// Un usuari anònim veu tots els articles; un autenticat només els seus.
function comptarArticles(PDO $pdo, ?int $uid): int {
    $q=$pdo->prepare('SELECT COUNT(*) FROM articles'.($uid===null?'':' WHERE user_id = :uid'));
    $q->execute($uid===null?[]:['uid'=>$uid]); return (int)$q->fetchColumn();
}
function obtenirArticles(PDO $pdo, int $limit, int $offset, ?int $uid): array {
    // El filtre és el mateix que al COUNT perquè la paginació sigui coherent.
    $q=$pdo->prepare('SELECT id,titol,cos FROM articles'.($uid===null?'':' WHERE user_id = :uid').' ORDER BY id DESC LIMIT :limit OFFSET :offset');
    if ($uid!==null) $q->bindValue(':uid',$uid,PDO::PARAM_INT);
    $q->bindValue(':limit',$limit,PDO::PARAM_INT); $q->bindValue(':offset',$offset,PDO::PARAM_INT);
    $q->execute(); return $q->fetchAll();
}
function articlePropi(PDO $pdo,int $id,int $uid): ?array {
    $q=$pdo->prepare('SELECT id,titol,cos FROM articles WHERE id=? AND user_id=?'); $q->execute([$id,$uid]); return $q->fetch()?:null;
}
function inserirArticle(PDO $pdo,string $titol,string $cos,int $uid): void {
    $q=$pdo->prepare('INSERT INTO articles (titol,cos,user_id) VALUES (?,?,?)'); $q->execute([$titol,$cos,$uid]);
}
function editarArticle(PDO $pdo,int $id,string $titol,string $cos,int $uid): void {
    // La propietat es comprova també a la consulta que modifica les dades.
    $q=$pdo->prepare('UPDATE articles SET titol=?,cos=? WHERE id=? AND user_id=?'); $q->execute([$titol,$cos,$id,$uid]);
}
function eliminarArticle(PDO $pdo,int $id,int $uid): void {
    $q=$pdo->prepare('DELETE FROM articles WHERE id=? AND user_id=?'); $q->execute([$id,$uid]);
}
