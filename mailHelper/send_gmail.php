<?php
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    // Server settings
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'your_gmail@gmail.com'; // Gmail của bạn
    $mail->Password = 'your_app_password';    // App Password (xem hướng dẫn bên dưới)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // Recipients
    $mail->setFrom('your_gmail@gmail.com', 'Phòng khám');
    $mail->addAddress('nguoinha@gmail.com', 'Người nhà bệnh nhân');

    // Content
    $mail->isHTML(true);
    $mail->Subject = 'Thông báo từ phòng khám';
    $mail->Body    = 'Có thông báo mới cho người nhà bệnh nhân. <b>Chi tiết:</b> ...';
    $mail->AltBody = 'Có thông báo mới cho người nhà bệnh nhân. Chi tiết: ...';

    $mail->send();
    echo 'Gửi mail thành công!';
} catch (Exception $e) {
    echo "Không gửi được mail. Lỗi: {$mail->ErrorInfo}";
}