<?php
session_start();
require_once __DIR__ . '/utils/tool.php';
require_once __DIR__ . '/utils/bdd.php';
require_once __DIR__ . '/model/book.php';
require_once __DIR__ . '/model/category.php';

if (empty($_SESSION['user'])) {
    redirect('connexion.php');
}

$bdd = getBdd();
$categories = getAllCategories($bdd);

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = sanitize($_POST['title'] ?? '');
    $description = sanitize($_POST['description'] ?? '');
    $publication_date = sanitize($_POST['publication_date'] ?? '');
    $author = sanitize($_POST['author'] ?? '');
    $id_category = (int)($_POST['id_category'] ?? 0);

    if ($title === '' || $id_category <= 0) {
        $errors[] = 'Le titre et la catégorie sont requis.';
    } else {
        $data = [
            'title' => $title,
            'description' => $description,
            'publication_date' => $publication_date ?: null,
            'author' => $author,
            'id_category' => $id_category,
            'id_user' => (int)$_SESSION['user']['id_user']
        ];
        $ok = addBook($bdd, $data);
        if ($ok) {
            $success = 'Livre ajouté avec succès.';
        } else {
            $errors[] = 'Erreur ajout du livre';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <h1>Ajouter un livre</h1>
<?php foreach ($errors as $e): ?><p style="color:red"><?= $e ?></p><?php endforeach; ?>
  <?php if ($success): ?><p style="color:green"><?= $success ?></p><?php endif; ?>

  <form method="post" action="">
    <p>Titre: <input name="title" value="<?= isset($title) ? htmlspecialchars($title) : '' ?>"></p>
    <p>Description: <textarea name="description"><?= isset($description) ? htmlspecialchars($description) : '' ?></textarea></p>
    <p>Date de publication: <input type="date" name="publication_date" value="<?= isset($publication_date) ? htmlspecialchars($publication_date) : '' ?>"></p>
    <p>Auteur: <input name="author" value="<?= isset($author) ? htmlspecialchars($author) : '' ?>"></p>
    <p>Catégorie:
      <select name="id_category">
        <option value="0">-- Choisir --</option>
        <?php foreach ($categories as $c): ?>
          <option value="<?= $c['id_category'] ?>" <?= (isset($id_category) && $id_category == $c['id_category']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($c['name']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </p>
    <p><button type="submit">Ajouter</button></p>
  </form>
  <p><a href="index.php">Retour</a></p>
</body>
</html>