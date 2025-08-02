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

// Statistiques produits
$products = getProducts();
$stats = getSalesStats(); // à coder dans functions.php

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Statistiques</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Statistiques générales</h2>
    <ul>
        <li>Total ventes : <strong><?= $stats['total_sales'] ?></strong></li>
        <li>Gain total : <strong><?= $stats['total_gain'] ?> Francs</strong></li>
        <li>Perte (remboursements, etc) : <strong><?= $stats['total_loss'] ?> Francs</strong></li>
        <li>Produit le plus vendu : <strong><?= $stats['top_product'] ?></strong></li>
    </ul>
    <h4>Stocks actuels :</h4>
    <table class="table">
        <thead><tr><th>Produit</th><th>Stock</th><th>Vendu</th></tr></thead>
        <tbody>
        <?php foreach($products as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= $p['stock'] ?? '-' ?></td>
                <td><?= $stats['sold'][$p['id']] ?? 0 ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>