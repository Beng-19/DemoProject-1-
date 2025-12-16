<?php
session_start();
require_once('model/connect.php');

// Lấy giỏ hàng từ session
$cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];

// Tính tổng tiền giỏ hàng
$totalPrice = 0;
foreach ($cart as $item) {
    $totalPrice += $item['price'] * $item['quantity'];
}
?>

<?php include("model/header.php"); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh Toán - MyLiShop</title>

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    <style>
        .checkout-container {
            width: 80%;
            margin: 40px auto;
            padding: 25px;
            background: #fff;
            border-radius: 10px;
            border: 1px solid #ddd;
        }
        .checkout-title {
            text-align: center;
            font-size: 26px;
            font-weight: bold;
            color: #ff0066;
            margin-bottom: 25px;
        }
        .order-summary {
            margin-bottom: 30px;
        }
        .total-price {
            font-size: 20px;
            font-weight: bold;
            color: #ff0066;
            margin-top: 15px;
        }
        .btn-submit {
            background-color: #ff0066;
            color: #fff;
            border-radius: 25px;
            padding: 10px 25px;
            font-size: 16px;
            transition: 0.3s;
        }
        .btn-submit:hover {
            background-color: #e6005c;
        }
    </style>
</head>

<body>

<div class="checkout-container">
    <h2 class="checkout-title">Thanh Toán Đơn Hàng</h2>

    <!-- Nếu giỏ hàng trống -->
    <?php if (empty($cart)) : ?>
        <div class="alert alert-warning text-center">
            Giỏ hàng của bạn đang trống.  
            <a href="index.php" class="btn btn-success">Mua sắm ngay</a>
        </div>
    <?php else : ?>

        <!-- ================== DANH SÁCH SẢN PHẨM ================== -->
        <h3>Đơn hàng của bạn</h3>
        <table class="table table-bordered order-summary">
            <thead>
                <tr>
                    <th>Hình ảnh</th>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Tạm tính</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $item): ?>
                <tr>
                    <td><img src="<?php echo $item['image']; ?>" width="70"></td>
                    <td><?php echo $item['name']; ?></td>
                    <td><?php echo number_format($item['price'], 0, ',', '.'); ?>₫</td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($item['price'] * $item['quantity'], 0, ',', '.'); ?>₫</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p class="total-price">
            Tổng cộng: <?php echo number_format($totalPrice, 0, ',', '.'); ?>₫
        </p>

        <!-- ================== FORM THÔNG TIN NGƯỜI NHẬN ================== -->
        <h3>Thông tin người nhận</h3>
        <form action="process-checkout.php" method="POST">

            <div class="form-group">
                <label>Họ và tên</label>
                <input type="text" name="fullname" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Số điện thoại</label>
                <input type="text" name="phone" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Địa chỉ giao hàng</label>
                <textarea name="address" class="form-control" rows="3" required></textarea>
            </div>

            <input type="hidden" name="total_price" value="<?php echo $totalPrice; ?>">

            <button type="submit" class="btn btn-submit">Đặt hàng</button>
        </form>

    <?php endif; ?>
</div>

</body>
</html>
