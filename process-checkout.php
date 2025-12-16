<?php
session_start();
require_once('model/connect.php');

// Nếu giỏ hàng trống → không xử lý
if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
    die("Giỏ hàng trống, không thể đặt hàng!");
}

$cart = $_SESSION['cart'];

// Nhận dữ liệu từ form
$fullname = $_POST['fullname'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$total_price = $_POST['total_price'] ?? 0;

// Kiểm tra dữ liệu bắt buộc
if ($fullname == "" || $phone == "" || $address == "") {
    die("Vui lòng nhập đầy đủ thông tin!");
}

// Lưu đơn hàng vào bảng orders
$stmt = $conn->prepare("INSERT INTO orders (fullname, phone, address, total_price, created_at)
                        VALUES (:fullname, :phone, :address, :total_price, NOW())");

$stmt->bindParam(':fullname', $fullname);
$stmt->bindParam(':phone', $phone);
$stmt->bindParam(':address', $address);
$stmt->bindParam(':total_price', $total_price);

$stmt->execute();

// Lấy ID đơn hàng vừa tạo
$order_id = $conn->lastInsertId();

// Lưu từng sản phẩm vào bảng order_items
foreach ($cart as $item) {
    $stmt = $conn->prepare("INSERT INTO order_items (order_id, product_name, price, quantity, image)
                            VALUES (:order_id, :product_name, :price, :quantity, :image)");
    
    $stmt->bindParam(':order_id', $order_id);
    $stmt->bindParam(':product_name', $item['name']);
    $stmt->bindParam(':price', $item['price']);
    $stmt->bindParam(':quantity', $item['quantity']);
    $stmt->bindParam(':image', $item['image']);

    $stmt->execute();
}

// Xóa giỏ hàng sau khi đặt thành công
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt Hàng Thành Công</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        .success-box {
            width: 60%;
            margin: 40px auto;
            padding: 30px;
            background: #fff;
            border-radius: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        .success-title {
            font-size: 26px;
            color: #28a745;
            font-weight: bold;
        }
        .success-msg {
            font-size: 18px;
            margin-top: 10px;
            color: #555;
        }
        .btn-home {
            background-color: #ff0066;
            color: #fff;
            padding: 10px 25px;
            margin-top: 20px;
            border-radius: 25px;
            font-size: 16px;
        }
        .btn-home:hover {
            background-color: #e6005c;
        }
    </style>
</head>

<body>

<div class="success-box">
    <h2 class="success-title"><i class="glyphicon glyphicon-ok-circle"></i> Đặt hàng thành công!</h2>
    <p class="success-msg">Cảm ơn bạn <strong><?php echo htmlspecialchars($fullname); ?></strong> đã mua sắm tại MyLiShop.</p>
    <p class="success-msg">Chúng tôi sẽ liên hệ để xác nhận đơn hàng trong thời gian sớm nhất.</p>

    <a href="index.php" class="btn btn-home">Quay lại trang chủ</a>
</div>

</body>
</html>
