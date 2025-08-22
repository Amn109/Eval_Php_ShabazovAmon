<?php

require_once __DIR__ . '/../utils/bdd.php';

function addBook(PDO $bdd, array $data): bool {
    $sql = 'INSERT INTO book (title, description, publication_date, author, id_category, id_user)
            VALUES (:title, :description, :publication_date, :author, :id_category, :id_user)';
    $stmt = $bdd->prepare($sql);
    return $stmt->execute([
        'title' => $data['title'],
        'description' => $data['description'],
        'publication_date' => $data['publication_date'] ?: null,
        'author' => $data['author'],
        'id_category' => $data['id_category'],
        'id_user' => $data['id_user']
    ]);
}

function getBooksByUser(PDO $bdd, int $userId): array {
    $sql = 'SELECT b.*, c.name as category_name
            FROM book b
            JOIN category c ON b.id_category = c.id_category
            WHERE b.id_user = :id_user
            ORDER BY b.created_at DESC';
    $stmt = $bdd->prepare($sql);
    $stmt->execute(['id_user' => $userId]);
    return $stmt->fetchAll();
}