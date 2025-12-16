<?php
// users/send-mail.php
// Hàm gửi email bằng PHPMailer + MailHog (local)

// =======================
// USE PHPMailer
// =======================
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use PHPMailer\PHPMailer\SMTP;

// =======================
// ROOT PATH
// =======================
// users/ -> DemoProject (1)/
define('ROOT_PATH', dirname(__DIR__));

// =======================
// REQUIRE PHPMailer
// (theo đúng cấu trúc thư mục của bạn: model/phpmailer/src)
// =======================
require_once ROOT_PATH . '/phpmailer/src/Exception.php';
require_once ROOT_PATH . '/phpmailer/src/PHPMailer.php';
require_once ROOT_PATH . '/phpmailer/src/SMTP.php';

/**
 * Hàm gửi email (MailHog local)
 *
 * @param string $recipientEmail  Email người nhận
 * @param string $subject         Tiêu đề
 * @param string $body            Nội dung HTML
 * @param string $recipientName   Tên người nhận
 * @return bool
 */
function sendEmail($recipientEmail, $subject, $body, $recipientName = 'Khách hàng')
{
    $mail = new PHPMailer(true);

    try {
        // =======================
        // SMTP CONFIG (MAILHOG)
        // =======================
        $mail->isSMTP();
        $mail->Host = 'localhost';
        $mail->Port = 1025;

        $mail->SMTPAuth = false;
        $mail->SMTPSecure = false;     // BẮT BUỘC
        $mail->SMTPAutoTLS = false;    // BẮT BUỘC

        // =======================
        // SENDER & RECEIVER
        // =======================
        $mail->setFrom('test@demoproject.local', 'DemoProject Local');
        $mail->addAddress($recipientEmail, $recipientName);

        // =======================
        // CONTENT
        // =======================
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->CharSet = 'UTF-8';

        // =======================
        // DEBUG (CHỈ DÙNG KHI LỖI)
        // =======================
        // $mail->SMTPDebug = 2;
        // $mail->Debugoutput = 'html';

        $mail->send();
        return true;

    } catch (Exception $e) {
        error_log('MailHog error: ' . $mail->ErrorInfo);
        return false;
    }
}
