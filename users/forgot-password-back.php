<?php
session_start();

require_once('../model/connect.php'); // PDO
require_once('send-mail.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $_SESSION['forgot_error'] = 'Vui lòng nhập email.';
        header('Location: forgot-password.php');
        exit;
    }

    // =======================
    // CHECK EMAIL EXISTS
    // =======================
    $sql = "SELECT fullname FROM users WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        $_SESSION['forgot_error'] = 'Email không tồn tại.';
        header('Location: forgot-password.php');
        exit;
    }

    $fullname = $user['fullname'];

    // =======================
    // CREATE TOKEN
    // =======================
    $token  = bin2hex(random_bytes(32));
    $expire = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    // =======================
    // SAVE TOKEN
    // =======================
    $update = "
        UPDATE users 
        SET reset_token = :token, reset_token_expire = :expire 
        WHERE email = :email
    ";
    $stmt = $conn->prepare($update);
    $stmt->bindParam(':token', $token);
    $stmt->bindParam(':expire', $expire);
    $stmt->bindParam(':email', $email);
    $stmt->execute();

    // =======================
    // SEND EMAIL
    // =======================
    $resetLink = "http://localhost/DemoProject/users/reset-password.php?token={$token}";

    $subject = "🔐 Đặt lại mật khẩu";
    $body = "
        <h2>Chào {$fullname}</h2>
        <p>Bạn đã yêu cầu đặt lại mật khẩu.</p>
        <p>Link có hiệu lực trong <b>15 phút</b>:</p>
        <a href='{$resetLink}'>{$resetLink}</a>
        <p>Nếu không phải bạn, hãy bỏ qua email này.</p>
    ";

    sendEmail($email, $subject, $body, $fullname);

    $_SESSION['forgot_msg'] = 'Đã gửi link reset mật khẩu. Vui lòng kiểm tra email.';
    header('Location: forgot-password.php');
    exit;
}
