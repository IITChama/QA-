<?php
// Database config
$conn = new mysqli("localhost", "root", "", "qaprimo");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Load PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
require 'vendor/autoload.php'; // Install via composer

function sendMail($to, $subject, $body) {
    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com'; // your mail server
        $mail->SMTPAuth = true;
        $mail->Username = 'chamathkaa19@gmail.com'; // your email
        $mail->Password = 'fhqj inrc dclk nags';    // app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('chamathkaa19@gmail.com', 'QA System');
        $mail->addAddress($to);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
    } catch (Exception $e) {
        error_log("Mailer Error: {$mail->ErrorInfo}");
    }
}

// Today's date
$today = new DateTime();

$query = "SELECT * FROM qa_samples";
$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
    $sampleDate = new DateTime($row['sample_date']);
    $months = ($sampleDate->diff($today)->y * 12) + $sampleDate->diff($today)->m;
    $email = $row['email_to_notify']; // adjust field name

    if ($months == 4 && $row['email_sent_4m'] == 0) {
        sendMail($email, 
            "⚠️ Sample Expiring Soon", 
            "Sample {$row['sample_name']} will expire in 2 months. Info: {$row['item_info']}");

        // Update flag
        $conn->query("UPDATE qa_samples SET email_sent_4m = 1 WHERE id = {$row['id']}");
    }

    if ($months == 6 && $row['email_sent_6m'] == 0) {
        sendMail($email, 
            "❌ Sample Expired", 
            "Sample {$row['sample_name']} has expired. Info: {$row['item_info']}");

        // Update flag
        $conn->query("UPDATE qa_samples SET email_sent_6m = 1 WHERE id = {$row['id']}");
    }
}

$conn->close();
?>
