<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require 'PHPMailer/src/Exception.php';

try {
    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'chamathkaa19@gmail.com';  // Your Gmail
    $mail->Password   = 'fhqj inrc dclk nags';     // 16-char App Password (make sure this is correct)
    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    // Recipients
    $mail->setFrom('chamathkaa19@gmail.com', 'Your Name');
    $mail->addAddress('chamathkaa19@gmail.com');   // Recipient email

    // Content
    $mail->isHTML(true);
    $mail->Subject = '📅Master Sample Expiry Alert!';
    $mail->Body    = 'This is a reminder that one of your products is expiring soon. Please check your dashboard.';

    $mail->send();
    echo '✅ Email has been sent!';
} catch (Exception $e) {
    echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>
