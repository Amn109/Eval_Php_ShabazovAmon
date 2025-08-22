<?php
session_start();
require_once __DIR__ . '/utils/bdd.php';
require_once __DIR__ . '/model/book.php';

if (empty($_SESSION['user'])) {
    header('Location: connexion.php');
    exit;
}

$bdd = getBdd();
$userId = (int)$_SESSION['user']['id_user'];
$books = getBooksByUser($bdd, $userId);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <h1>Mes livres</h1>
  <?php if (empty($books)): ?>
    <p>Vous n'avez ajouté aucun livre.</p>
  <?php else: ?>
    <?php foreach ($books as $b): ?>
      <article>
        <h2><?= htmlspecialchars($b['title']) ?></h2>
        <p><strong>Auteur:</strong> <?= htmlspecialchars($b['author']) ?> | <strong>Catégorie:</strong> <?= htmlspecialchars($b['category_name']) ?></p>
        <p><strong>Date publication:</strong> <?= htmlspecialchars($b['publication_date']) ?></p>
        <p><?= nl2br(htmlspecialchars($b['description'])) ?></p>
      </article>
      <hr>
    <?php endforeach; ?>
  <?php endif; ?>
  <p><a href="index.php">Retour</a></p>
</body>
</html>