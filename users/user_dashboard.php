<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_name = $_SESSION['user_name'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
<div class="container" style="margin-top: 50px;">
    <div class="jumbotron">
        <h1>Chào mừng, <?php echo htmlspecialchars($user_name); ?>!</h1>
        <p>Bạn đã đăng nhập thành công vào hệ thống. Email thông báo đã được gửi đến địa chỉ của bạn.</p>
        <p><a href="logout.php" class="btn btn-danger">Đăng Xuất</a></p>
    </div>
</div>
</body>
</html>