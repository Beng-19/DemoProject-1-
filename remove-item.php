<?php
session_start();

// Lấy ID sản phẩm cần xóa
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Nếu ID tồn tại trong giỏ hàng thì xóa
if ($id > 0 && isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

// Điều hướng lại giỏ hàng
header("Location: view-cart.php");
exit();
