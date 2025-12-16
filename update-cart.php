<?php
session_start();

if (!isset($_SESSION['cart'])) {
    die("Giỏ hàng không tồn tại!");
}

$id = $_POST['id'] ?? '';
$quantity = intval($_POST['quantity'] ?? 1);

// Không cho số lượng < 1
if ($quantity < 1) $quantity = 1;

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] = $quantity;
}

header("Location: view-cart.php");
exit;
?>
