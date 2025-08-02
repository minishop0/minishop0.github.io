<?php
session_start();
require 'db.php';
require 'functions.php';

$cart = getCart();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove'])) {
    removeFromCart($_POST['remove']);
}

$total = 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier | MiniShop</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h2>Votre panier</h2>
        <?php if (empty($cart)): ?>
            <p>Votre panier est vide.</p>
        <?php else: ?>
            <table class="table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['name']) ?></td>
                            <td><?= htmlspecialchars($item['price']) ?> Francs</td>
                            <td>
                                <form method="post">
                                    <button name="remove" value="<?= $item['id'] ?>" class="btn btn-danger btn-sm">Retirer</button>
                                </form>
                            </td>
                        </tr>
                        <?php $total += $item['price']; ?>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p class="fw-bold">Total : <?= $total ?> Francs</p>
            <a href="checkout.php" class="btn btn-primary">Passer à la caisse</a>
        <?php endif; ?>
    </div>
</body>
</html>