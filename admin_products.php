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

// Ajout produit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = intval($_POST['price']);
    $image = $_POST['image'];
    $stock = intval($_POST['stock']);
    addProduct($name, $desc, $price, $image, $stock); // à coder dans functions.php
}

// Suppression produit
if (isset($_GET['delete'])) {
    deleteProduct($_GET['delete']); // à coder dans functions.php
}

// Liste produits
$products = getProducts();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Produits</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
<div class="container mt-4">
    <h2>Gestion des produits</h2>
    <form method="post" class="mb-4">
        <div class="row">
            <div class="col"><input name="name" class="form-control" placeholder="Nom" required></div>
            <div class="col"><input name="description" class="form-control" placeholder="Description" required></div>
            <div class="col"><input name="price" class="form-control" type="number" min="0" placeholder="Prix" required></div>
            <div class="col"><input name="image" class="form-control" placeholder="URL image" required></div>
            <div class="col"><input name="stock" class="form-control" type="number" min="0" placeholder="Stock"></div>
            <div class="col"><button type="submit" name="add_product" class="btn btn-success">Ajouter</button></div>
        </div>
    </form>
    <table class="table">
        <thead><tr><th>Nom</th><th>Prix</th><th>Stock</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach($products as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['name']) ?></td>
                <td><?= $p['price'] ?></td>
                <td><?= $p['stock'] ?? '-' ?></td>
                <td>
                    <a href="?delete=<?= $p['id'] ?>" class="btn btn-danger btn-sm">Supprimer</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>