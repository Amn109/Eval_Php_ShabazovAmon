<?php

session_start();
require_once __DIR__ . '/utils/tool.php';
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <nav>
    <?php if (!empty($_SESSION['user'])): ?>
      Bonjour <?= htmlspecialchars($_SESSION['user']['firstname']) ?> |
      <a href="addBook.php">Ajouter un livre</a> |
      <a href="showAllBook.php">Mes livres</a> |
      <a href="deconnexion.php">Se déconnecter</a>
    <?php else: ?>
      <a href="register.php">S'inscrire</a> |
      <a href="connexion.php">Se connecter</a>
    <?php endif; ?>
  </nav>

  <main>
    <h1>Bienvenue sur la platforme de gestion de livres</h1>
    <p>Suivez les liens du menu pour s'inscrire, vous connecter et gérer vos livres.</p>
  </main>
</body>
</html>