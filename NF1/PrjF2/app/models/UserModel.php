<?php
// Autor: Rasen Medina | PrjF2 — RAS Football.
// El model concentra les consultes SQL; les dades mai es concatenen al SQL.
function buscarUsuari(PDO $pdo, string $email): ?array {
    $q = $pdo->prepare('SELECT id, nickname, password, social_provider FROM users WHERE email = :email');
    $q->execute(['email'=>$email]);
    return $q->fetch() ?: null;
}
function nicknameExisteix(PDO $pdo, string $nickname): bool {
    $q = $pdo->prepare('SELECT 1 FROM users WHERE nickname = :nickname');
    $q->execute(['nickname'=>$nickname]);
    return (bool)$q->fetchColumn();
}
function registrarUsuari(PDO $pdo, string $email, string $nickname, string $nom, string $password): void {
    // El hash incorpora un salt aleatori; no guardem la contrasenya original.
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $q = $pdo->prepare('INSERT INTO users (email,nickname,fullname,password) VALUES (?,?,?,?)');
    $q->execute([$email,$nickname,$nom,$hash]);
}

// El model només retorna camps públics per a la gestió administrativa.
function llistarUsuaris(PDO $pdo): array {
    return $pdo->query('SELECT id,nickname,email,admin FROM users ORDER BY id')->fetchAll();
}
// La restricció admin=0 protegeix també davant peticions manipulades.
function eliminarUsuari(PDO $pdo,int $id): bool {
    $q=$pdo->prepare('DELETE FROM users WHERE id=? AND admin=0');
    $q->execute([$id]); return $q->rowCount()===1;
}
