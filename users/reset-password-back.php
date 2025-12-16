<?php
session_start();

require_once('../model/connect.php');
require_once('send-mail.php');

$token   = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirmPassword'] ?? '';

if ($password !== $confirm) {
    die('Mật khẩu không khớp.');
}

// =======================
// CHECK TOKEN
// =======================
$sql = "
    SELECT email, fullname 
    FROM users 
    WHERE reset_token = :token 
    AND reset_token_expire > NOW()
";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':token', $token);
$stmt->execute();

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die('Token không hợp lệ hoặc đã hết hạn.');
}

$email = $user['email'];
$fullname = $user['fullname'];

// =======================
// UPDATE PASSWORD
// =======================
$hashed = password_hash($password, PASSWORD_DEFAULT);

$update = "
    UPDATE users 
    SET password = :password, 
        reset_token = NULL, 
        reset_token_expire = NULL
    WHERE email = :email
";
$stmt = $conn->prepare($update);
$stmt->bindParam(':password', $hashed);
$stmt->bindParam(':email', $email);
$stmt->execute();

// =======================
// SEND CONFIRM EMAIL
// =======================
$subject = "✅ Mật khẩu đã được thay đổi";
$body = "
    <h2>Chào {$fullname}</h2>
    <p>Mật khẩu của bạn đã được thay đổi thành công.</p>
    <p>Nếu không phải bạn, hãy liên hệ hỗ trợ ngay.</p>
";

sendEmail($email, $subject, $body, $fullname);

$_SESSION['login_error'] = 'reset_success';
header('Location: login.php');
exit;
