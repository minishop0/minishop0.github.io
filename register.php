<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, password, balance) VALUES (?, ?, 500)");
    try {
        $stmt->execute([$username, $password]);
        $_SESSION['user'] = [
            'id' => $pdo->lastInsertId(),
            'username' => $username,
            'balance' => 500
        ];
        header('Location: index.php');
        exit;
    } catch (Exception $e) {
        $msg = "Nom d'utilisateur déjà utilisé";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription | MiniShop</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h2>Inscription</h2>
        <?php if (!empty($msg)): ?>
            <div class="alert alert-danger"><?= $msg ?></div>
        <?php endif; ?>
        <form method="post">
            <div class="mb-3">
                <label>Nom d'utilisateur</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button class="btn btn-success" type="submit">Inscription</button>
        </form>
    </div>
</body>
</html>