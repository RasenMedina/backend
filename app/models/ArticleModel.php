<?php
/**
 * Autor: Rasen Mediñà i Masdeu
 * Títol: Model d’articles
 * Descripció: Consulta i modifica articles mitjançant PDO i filtres de propietat.
 */
// Un usuari anònim veu tots els articles; un autenticat només els seus.
// Mateix filtre per al recompte i la llista: evita pàgines buides incorrectes.
function filtreArticles(?int $uid, string $cerca): array {
    $condicions = []; $params = [];
    if ($uid !== null) { $condicions[] = 'user_id = :uid'; $params['uid'] = $uid; }
    if ($cerca !== '') {
        $condicions[] = '(titol LIKE :titol OR cos LIKE :cos)';
        $params['titol'] = $params['cos'] = '%'.$cerca.'%';
    }
    return [$condicions ? ' WHERE '.implode(' AND ', $condicions) : '', $params];
}
function comptarArticles(PDO $pdo, ?int $uid, string $cerca = ''): int {
    [$where,$params] = filtreArticles($uid,$cerca);
    $q = $pdo->prepare('SELECT COUNT(*) FROM articles'.$where);
    $q->execute($params); return (int)$q->fetchColumn();
}
function obtenirArticles(PDO $pdo, int $limit, int $offset, ?int $uid, string $cerca = '', string $ordre = 'date-desc'): array {
    [$where,$params] = filtreArticles($uid,$cerca);
    // ORDER BY no admet paràmetres per als noms de columna: llista tancada.
    $ordres = ['date-desc'=>'creat_at DESC,id DESC','date-asc'=>'creat_at ASC,id ASC','az'=>'titol ASC,cos ASC,id ASC','za'=>'titol DESC,cos DESC,id DESC'];
    $q = $pdo->prepare('SELECT id,titol,cos FROM articles'.$where.' ORDER BY '.($ordres[$ordre]??$ordres['date-desc']).' LIMIT :limit OFFSET :offset');
    foreach ($params as $k=>$v) $q->bindValue(':'.$k,$v,is_int($v)?PDO::PARAM_INT:PDO::PARAM_STR);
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
