<?php
session_start();
require 'db.php';
require 'functions.php';

if (!isset($_SESSION['admin_pin']) || $_SESSION['admin_pin'] !== 9090) {
    if (isset($_POST['pin']) && $_POST['pin'] == 9090) {
        $_SESSION['admin_pin'] = 9090;
    } else {
        ?>
        <form method="post" style="margin:4em auto; max-width:400px;">
            <h2>Accès admin</h2>
            <input type="password" name="pin" placeholder="Code PIN" class="form-control mb-2" required>
            <button type="submit" class="btn btn-dark">Valider</button>
        </form>
        <?php
        exit;
    }
}

// Liste utilisateurs
$users = getAllUsers(); // à coder dans functions.php

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Comptes</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Utilisateurs inscrits</h2>
    <table class="table">
        <thead><tr><th>Nom d'utilisateur</th><th>Solde</th><th>ID</th></tr></thead>
        <tbody>
        <?php foreach($users as $u): ?>
            <tr>
                <td><?= htmlspecialchars($u['username']) ?></td>
                <td><?= $u['balance'] ?></td>
                <td><?= $u['id'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>