<?php
$order_id = $_GET['order_id'] ?? 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Đặt hàng thành công</title>
    <style>
        body { text-align:center; padding:50px; font-family:sans-serif; }
        h2 { color:#CC0000; }
    </style>
</head>
<body>
    <h2>🎉 Đặt hàng thành công!</h2>
    <p>Mã đơn hàng của bạn: <strong>#<?php echo $order_id; ?></strong></p>
    <a href="index.php">Tiếp tục mua sắm</a>
</body>
</html>
