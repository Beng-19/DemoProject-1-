<?php
session_start();
require_once('model/connect.php');

// Nếu chưa có giỏ hàng thì tạo mảng giỏ hàng
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Lấy id sản phẩm từ URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Nếu không có id thì quay lại trang trước
if ($id <= 0) {
    header("Location: index.php");
    exit();
}

// Lấy thông tin sản phẩm từ database
$sql = "SELECT id, name, price, image FROM products WHERE id = :id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

// Nếu sản phẩm tồn tại
if ($product) {

    // Nếu sản phẩm đã tồn tại trong giỏ thì +1 số lượng
    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += 1;
    } else {
        // Nếu chưa có, thêm mới
        $_SESSION['cart'][$id] = [
            'id'       => $product['id'],
            'name'     => $product['name'],
            'price'    => $product['price'],
            'image'    => $product['image'],
            'quantity' => 1
        ];
    }
}

// Sau khi thêm → chuyển đến trang xem giỏ hàng
header("Location: view-cart.php");
exit();

