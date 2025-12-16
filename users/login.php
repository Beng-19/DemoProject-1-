<?php
// login.php (Chỉ xử lý giao diện và hiển thị lỗi)
session_start();

// Đảm bảo đường dẫn đến file connect.php là chính xác
require_once('../model/connect.php'); // Giả định connect.php nằm ngoài users

// --- HIỂN THỊ THÔNG BÁO LỖI/THÀNH CÔNG ---
$login_error = '';
$login_success = '';

if (isset($_SESSION['login_error'])) {
    $error_code = $_SESSION['login_error'];
    switch ($error_code) {
        case 'missing_fields':
            $login_error = 'Vui lòng điền đầy đủ email và mật khẩu.';
            break;
        case 'invalid_credentials':
            $login_error = 'Email hoặc mật khẩu không đúng.';
            break;
        default:
            $login_error = 'Đã xảy ra lỗi hệ thống. Vui lòng thử lại.';
            break;
    }
    unset($_SESSION['login_error']);
}

// Kiểm tra thông báo thành công từ register-back.php
if (isset($_GET['status']) && $_GET['status'] === 'register_success') {
    $login_success = 'Đăng ký thành công! Vui lòng đăng nhập.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="icon" type="image/png" href="../images/logohong.png">
    <style>
        .login-container { max-width: 400px; margin: 100px auto; padding: 20px; border: 1px solid #ccc; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="container">
    <div class="login-container">
        <h3 class="text-center">Đăng Nhập Tài Khoản</h3>
        <?php if ($login_success): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($login_success); ?></div>
        <?php endif; ?>
        <?php if ($login_error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($login_error); ?></div>
        <?php endif; ?>
        
        <form method="POST" action="login-back.php"> 
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Mật khẩu:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Đăng Nhập</button>
        </form>
        <p class="text-center" style="margin-top: 15px;">
            Chưa có tài khoản? <a href="register.php">Đăng ký ngay</a>
        </p>
    </div>
</div>

</body>
</html>