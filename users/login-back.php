<?php
// users/login-back.php
session_start();

require_once('../model/connect.php'); // PDO
require_once('send-mail.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (empty($_POST['email']) || empty($_POST['password'])) {
        $_SESSION['login_error'] = 'missing_fields';
        header('Location: login.php');
        exit;
    }

    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // ✅ PDO chuẩn
    $sql = "SELECT id, fullname, password FROM users WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {

        // Lưu session
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $email;
        $_SESSION['user_name'] = $user['fullname'];

        // Gửi mail đăng nhập
        $subject = "🔑 Đăng nhập thành công";
        $time = date('Y-m-d H:i:s');
        $ip = $_SERVER['REMOTE_ADDR'];

        $body = "
            <h2>Chào {$user['fullname']}</h2>
            <p>Bạn vừa đăng nhập thành công.</p>
            <ul>
                <li>Thời gian: {$time}</li>
                <li>IP: {$ip}</li>
            </ul>
        ";

        sendEmail($email, $subject, $body, $user['fullname']);

        header('Location: ../index.php');
        exit;
    }

    // Sai tài khoản
    $_SESSION['login_error'] = 'invalid_credentials';
    header('Location: login.php');
    exit;
}
