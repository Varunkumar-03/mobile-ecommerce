<?php
session_start();
$id = $_GET['id'] ?? null;
if ($id && isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
    $_SESSION['success'] = "Item removed from cart.";
}
header("Location: cart.php");
exit;
?>
