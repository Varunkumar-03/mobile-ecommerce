<?php
session_start();
require_once 'config.php';

$id = $_GET['id'] ?? null;
if ($id) {
    // Check if product is custom or out of stock
    $stmt = $pdo->prepare("SELECT stock, category FROM products WHERE id = ?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();
    
    if ($product) {
        if ($product['category'] == 'custom') {
            $_SESSION['error'] = "Custom cases cannot be added directly to the cart.";
        } elseif ($product['stock'] <= 0) {
            $_SESSION['error'] = "Sorry, this product is out of stock.";
        } else {
            if (!isset($_SESSION['cart'])) {
                $_SESSION['cart'] = [];
            }
            
            $current_qty = $_SESSION['cart'][$id] ?? 0;
            if ($current_qty + 1 > $product['stock']) {
                $_SESSION['error'] = "Cannot add more. Only " . $product['stock'] . " in stock.";
            } else {
                $_SESSION['cart'][$id] = $current_qty + 1;
                $_SESSION['success'] = "Item added to cart!";
            }
        }
    }
}
header("Location: " . ($_SERVER['HTTP_REFERER'] ?: 'shop.php'));
exit;
?>
