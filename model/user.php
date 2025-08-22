<?php

require_once __DIR__ . '/../utils/bdd.php';

function getUserByEmail(PDO $bdd, string $email): ?array {
    $sql = 'SELECT * FROM users WHERE email = :email LIMIT 1';
    $stmt = $bdd->prepare($sql);
    $stmt->execute(['email' => $email]);
    $row = $stmt->fetch();
    return $row ?: null;
}

function createUser(PDO $bdd, string $firstname, string $lastname, string $email, string $passwordHash): bool {
    $sql = 'INSERT INTO users (firstname, lastname, email, password) VALUES (:firstname, :lastname, :email, :password)';
    $stmt = $bdd->prepare($sql);
    return $stmt->execute([
        'firstname' => $firstname,
        'lastname' => $lastname,
        'email' => $email,
        'password' => $passwordHash
    ]);
}