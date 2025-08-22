<?php

require_once __DIR__ . '/../utils/bdd.php';

function getAllCategories(PDO $bdd): array {
    $sql = 'SELECT * FROM category ORDER BY name';
    $stmt = $bdd->query($sql);
    return $stmt->fetchAll();
}

function getCategoryById(PDO $bdd, int $id): ?array {
    $sql = 'SELECT * FROM category WHERE id_category = :id';
    $stmt = $bdd->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch();
    return $row ?: null;
}