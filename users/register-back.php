<?php
// users/register-back.php
session_start();

// =======================
// INCLUDE FILES
// =======================
require_once('../model/connect.php'); // PDO
require_once('send-mail.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // =======================
    // GET & SANITIZE DATA
    // =======================
    $fullname = trim($_POST['fullname'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $phone    = trim($_POST['phone'] ?? '');
    $address  = trim($_POST['address'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirmPassword'] ?? '';

    // =======================
    // VALIDATION
    // =======================
    if (empty($fullname) || empty($username) || empty($email) || empty($password) || empty($confirmPassword)) {
        $_SESSION['register_error'] = 'missing_fields';
        header('Location: register.php');
        exit;
    }

    if ($password !== $confirmPassword) {
        $_SESSION['register_error'] = 'password_mismatch';
        header('Location: register.php');
        exit;
    }

    // =======================
    // HASH PASSWORD
    // =======================
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // =======================
    // CHECK EMAIL / USERNAME
    // =======================
    $check_sql = "SELECT id, email, username FROM users WHERE email = :email OR username = :username";
    $stmt = $conn->prepare($check_sql);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':username', $username);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {

        // Phân biệt email hay username
        $existing = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing['email'] === $email) {
            $_SESSION['register_error'] = 'email_exists';
        } else {
            $_SESSION['register_error'] = 'username_exists';
        }

        header('Location: register.php');
        exit;
    }

    // =======================
    // INSERT USER
    // =======================
    $insert_sql = "
        INSERT INTO users (fullname, username, email, phone, address, password)
        VALUES (:fullname, :username, :email, :phone, :address, :password)
    ";

    $stmt = $conn->prepare($insert_sql);
    $stmt->bindParam(':fullname', $fullname);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->bindParam(':address', $address);
    $stmt->bindParam(':password', $hashed_password);

    if ($stmt->execute()) {

        // =======================
        // SEND EMAIL AFTER REGISTER
        // =======================
        $subject = "🎉 Đăng ký tài khoản thành công";

        $body = "
            <h2>Xin chào {$fullname} 👋</h2>
            <p>Bạn đã <b>đăng ký thành công</b> tài khoản trên hệ thống <b>DemoProject</b>.</p>
            <ul>
                <li><b>Tên đăng nhập:</b> {$username}</li>
                <li><b>Email:</b> {$email}</li>
            </ul>
            <p>Bạn có thể đăng nhập ngay để bắt đầu sử dụng.</p>
            <p>Chúc bạn có trải nghiệm vui vẻ 💙</p>
        ";

        sendEmail($email, $subject, $body, $fullname);

        $_SESSION['register_success'] = 'Đăng ký thành công! Vui lòng kiểm tra email.';
        header('Location: login.php');
        exit;

    } else {
        $_SESSION['register_error'] = 'db_fail';
        error_log('Register DB Error');
        header('Location: register.php');
        exit;
    }
}
