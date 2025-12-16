<?php
require_once 'send-mail.php';

$result = sendEmail(
    'test@example.com',
    'Test gửi mail cục bộ',
    '<h2>MailHog OK!</h2><p>Gửi mail thành công 🎉</p>',
    'Người test'
);

echo $result ? 'GỬI THÀNH CÔNG' : 'GỬI THẤT BẠI';
