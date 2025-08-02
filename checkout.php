<?php
session_start();
require 'db.php';
require 'functions.php';

$cart = getCart();
$total = array_sum(array_column($cart, 'price'));
$user = getUser();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Paiement simulé, collecte info
    $name = $_POST['name'];
    $address = $_POST['address'];
    saveOrder($user['id'], $cart, $total, $name, $address);
    clearCart();
    $msg = "Commande enregistrée !";
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Paiement | MiniShop</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h2>Paiement simulé</h2>
        <?php if (!empty($msg)): ?>
            <div class="alert alert-success"><?= $msg ?></div>
        <?php endif; ?>
        <?php if ($total > 0): ?>
        <form method="post">
            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Adresse</label>
                <input type="text" name="address" class="form-control" required>
            </div>
            <p>Total à payer : <strong><?= $total ?> Francs</strong></p>
            <button class="btn btn-success" type="submit">Commander</button>
        </form>
        <?php else: ?>
            <p>Votre panier est vide.</p>
        <?php endif; ?>
    </div>
</body>
</html>