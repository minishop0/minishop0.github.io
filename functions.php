<?php
require_once 'db.php';

function getProducts() {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM products");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getProductById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function addToCart($id) {
    $_SESSION['cart'][] = $id;
}

function getCart() {
    global $pdo;
    if (empty($_SESSION['cart'])) return [];
    $ids = implode(',', array_map('intval', $_SESSION['cart']));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function removeFromCart($id) {
    if (isset($_SESSION['cart'])) {
        $_SESSION['cart'] = array_filter($_SESSION['cart'], fn($item) => $item != $id);
    }
}

function clearCart() {
    $_SESSION['cart'] = [];
}

function getUser() {
    // exemple : utilisateur connecté en session
    return $_SESSION['user'] ?? null;
}

function saveOrder($userId, $cart, $total, $name, $address) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, name, address) VALUES (?, ?, ?, ?)");
    $stmt->execute([$userId, $total, $name, $address]);
}

function playLoto($userId) {
    $rand = rand(1, 100);
    if ($rand <= 80) {
        return rand(100, 300);
    } elseif ($rand <= 95) {
        return rand(300, 500);
    } else {
        return 1000;
    }
}

function updateUserBalance($userId, $newBalance) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET balance = ? WHERE id = ?");
    $stmt->execute([$newBalance, $userId]);
}
?>