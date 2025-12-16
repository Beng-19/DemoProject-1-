<?php session_start(); ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quên mật khẩu</title>
</head>
<body>

<h2>Quên mật khẩu</h2>

<?php
if (isset($_SESSION['forgot_msg'])) {
    echo "<p style='color:green'>" . $_SESSION['forgot_msg'] . "</p>";
    unset($_SESSION['forgot_msg']);
}
if (isset($_SESSION['forgot_error'])) {
    echo "<p style='color:red'>" . $_SESSION['forgot_error'] . "</p>";
    unset($_SESSION['forgot_error']);
}
?>

<form action="forgot-password-back.php" method="POST">
    <input type="email" name="email" placeholder="Nhập email" required>
    <br><br>
    <button type="submit">Gửi link reset mật khẩu</button>
</form>

<a href="login.php">← Quay lại đăng nhập</a>

</body>
</html>
