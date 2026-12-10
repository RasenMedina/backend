<?php
// Autor: Rasen Medina | PrjF1 — RAS Football.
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
