<?php
session_start();
require 'db.php';
require 'functions.php';

$user = getUser();
$msg = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $user && $user['balance'] >= 200) {
    $result = playLoto($user['id']);
    $msg = "Félicitations, vous avez gagné " . $result . " Francs !";
    // Ajout au solde utilisateur
    updateUserBalance($user['id'], $user['balance'] + $result - 200);
    $user = getUser(); // rafraîchir
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Loto | MiniShop</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container mt-4">
        <h2>Jeu Loto</h2>
        <p>Solde actuel : <strong><?= $user ? $user['balance'] : 0 ?> Francs</strong></p>
        <form method="post">
            <button class="btn btn-warning" type="submit" <?= (!$user || $user['balance'] < 200) ? "disabled" : "" ?>>
                Acheter un coupon loto (200 Francs)
            </button>
        </form>
        <?php if ($msg): ?>
            <div class="alert alert-success mt-3"><?= $msg ?></div>
        <?php endif; ?>
        <p>80% de chance : coupon entre 100 et 300 Francs<br>
           15% de chance : coupon entre 300 et 500 Francs<br>
           5% de chance : coupon de 1000 Francs</p>
    </div>
</body>
</html>