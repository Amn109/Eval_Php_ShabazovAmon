<?php

session_start();
require_once __DIR__ . '/utils/tool.php';
require_once __DIR__ . '/utils/bdd.php';
require_once __DIR__ . '/model/user.php';

if (!empty($_SESSION['user'])) {
    redirect('index.php');
}

$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstname = sanitize($_POST['firstname'] ?? '');
    $lastname  = sanitize($_POST['lastname'] ?? '');
    $email     = sanitize($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';

    if ($firstname === '' || $lastname === '' || $email === '' || $password === '') {
    $errors[] = 'Tous les champs sont requis.';
 }
     
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email invalide.';
    } 
    
    else {
        $bdd = getBdd();
        if (getUserByEmail($bdd, $email)) {
            $errors[] = 'Un compte avec cet e-mail existe déjà.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $ok = createUser($bdd, $firstname, $lastname, $email, $hash);
            if ($ok) {
                $success = 'Compte créé avec succès. Vous pouvez maintenant vous connecter.';
            } else {
                $errors[] = 'Erreur lors de la création du compte.';
            }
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
  <h1>Inscription</h1>
  <?php foreach ($errors as $e): ?><p style="color:red"><?= $e ?></p><?php endforeach; ?>
  <?php if ($success): ?><p style="color:green"><?= $success ?></p><?php endif; ?>
  <form method="post" action="">
    <p>Prénom: <input name="firstname" value="<?= isset($firstname) ? htmlspecialchars($firstname) : '' ?>"></p>
    <p>Nom: <input name="lastname" value="<?= isset($lastname) ? htmlspecialchars($lastname) : '' ?>"></p>
    <p>Email: <input name="email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"></p>
    <p>Mot de passe: <input type="password" name="password"></p>
    <p><button type="submit">S'inscrire</button></p>
  </form>
  <p><a href="index.php">Retour</a></p>
</body>
</html>