<?php
session_start();
require_once('../model/connect.php');

$token = $_GET['token'] ?? '';

if (empty($token)) {
    die('Token không hợp lệ.');
}

$sql = "
    SELECT id 
    FROM users 
    WHERE reset_token = :token 
    AND reset_token_expire > NOW()
";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':token', $token);
$stmt->execute();

if ($stmt->rowCount() !== 1) {
    die('Link không hợp lệ hoặc đã hết hạn.');
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đặt lại mật khẩu</title>
</head>
<body>

<h2>Đặt lại mật khẩu</h2>

<form action="reset-password-back.php" method="POST">
    <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

    <input type="password" name="password" placeholder="Mật khẩu mới" required><br><br>
    <input type="password" name="confirmPassword" placeholder="Xác nhận mật khẩu" required><br><br>

    <button type="submit">Cập nhật mật khẩu</button>
</form>

</body>
</html>
