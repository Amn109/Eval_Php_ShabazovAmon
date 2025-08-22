<?php
session_start();
require_once __DIR__ . '/utils/tool.php';
require_once __DIR__ . '/utils/bdd.php';
require_once __DIR__ . '/model/user.php';

if (!empty($_SESSION['user'])) {
    redirect('index.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
}

    if ($email === ''|| $password === '') {
        $errors[] = 'Tous les champs sont requis.';
    } 
    else {
        $bdd = getBdd();
        $user = getUserByEmail($bdd, $email);
        if ( !$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Email ou mot de passe invalide.';
        } 
        else {
            $_SESSION['user'] = [
                'id_user' => $user['id_user'],
                'firstname' => $user['firstname'],
                'lastname' => $user['lastname'],
                'email' => $user['email']
            ];
            redirect('index.php');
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
  <h1>Connexion</h1>
  <?php foreach ($errors as $e): ?><p style="color:red"><?= $e ?></p><?php endforeach; ?>
  <form method="post" action="">
    <p>Email: <input name="email" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>"></p>
    <p>Mot de passe: <input type="password" name="password"></p>
    <p><button type="submit">Se connecter</button></p>
  </form>
  <p><a href="index.php">Retour</a></p>
</body>
</html>