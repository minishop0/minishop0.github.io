<?php
session_start();
require 'db.php';
require 'functions.php';

// Récupération des produits
$products = getProducts();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MiniShop | Accueil</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h1 class="text-center mb-4">Bienvenue sur MiniShop !</h1>
        <div class="row">
            <?php foreach($products as $product): ?>
            <div class="col-md-4 mb-3">
                <div class="card">
                    <img src="<?= htmlspecialchars($product['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($product['name']) ?>">
                    <div class="card-body">
                        <h5 class="card-title"><?= htmlspecialchars($product['name']) ?></h5>
                        <p class="card-text"><?= htmlspecialchars($product['description']) ?></p>
                        <p class="card-text fw-bold"><?= htmlspecialchars($product['price']) ?> Francs</p>
                        <a href="product.php?id=<?= $product['id'] ?>" class="btn btn-primary">Voir</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>