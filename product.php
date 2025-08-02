<?php
session_start();
require 'db.php';
require 'functions.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}
$product = getProductById($_GET['id']);
if (!$product) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    addToCart($product['id']);
    header('Location: cart.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?> | MiniShop</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-6">
                <img src="<?= htmlspecialchars($product['image']) ?>" class="img-fluid" alt="<?= htmlspecialchars($product['name']) ?>">
            </div>
            <div class="col-md-6">
                <h2><?= htmlspecialchars($product['name']) ?></h2>
                <p><?= htmlspecialchars($product['description']) ?></p>
                <p class="fw-bold"><?= htmlspecialchars($product['price']) ?> Francs</p>
                <form method="post">
                    <button class="btn btn-success" type="submit">Ajouter au panier</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>