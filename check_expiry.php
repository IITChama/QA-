
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$conn = new mysqli("localhost", "root", "", "qaprimo");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$messages = [];

$query = "SELECT * FROM qa_samples";
$result = $conn->query($query);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sampleDate = new DateTime($row['sample_date']);
        $today = new DateTime();
        $interval = $today->diff($sampleDate);
        $monthsPassed = $interval->y * 12 + $interval->m;

        $item = htmlspecialchars($row['article_name']);
        $fileNo = htmlspecialchars($row['file_no']);
        $category = htmlspecialchars($row['item_category']);
        $primoCode = htmlspecialchars($row['primo_code']);
        $date = $row['sample_date'];

        $popupMessage = '';
        $emailSubject = '';
        $emailBody = '';

        if ($monthsPassed >= 6) {
            $popupMessage = "<b>EXPIRED:</b> Item: <b>$item</b><br>File No: <b>$fileNo</b><br>Category: <b>$category</b><br>Primo Code: <b>$primoCode</b><br>Sample Date: <b>$date</b>";
            $emailSubject = "ALERT: Master Sample Item Expired!";
            $emailBody = "The following Master Sample Item has expired:\n\nItem: $item\nFile No: $fileNo\nCategory: $category\nPrimo Code: $primoCode\nSample Date: $date\n\nPlease take immediate action.";
        } elseif ($monthsPassed >= 4 && $monthsPassed < 6) {
            $popupMessage = "<b>WARNING:</b> Item will expire soon: <b>$item</b><br>File No: <b>$fileNo</b><br>Category: <b>$category</b><br>Primo Code: <b>$primoCode</b><br>Sample Date: <b>$date</b>";
            $emailSubject = "Reminder: Master Sample Item Expiring Soon";
            $emailBody = "The following Master Sample Item will expire soon:\n\nItem: $item\nFile No: $fileNo\nCategory: $category\nPrimo Code: $primoCode\nSample Date: $date\n\nPlease prepare for expiry.";
        }

        if ($popupMessage !== '') {
            $messages[] = $popupMessage;

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'chamathkaa19@gmail.com';
                $mail->Password = 'fhqj inrc dclk nags'; // Gmail App Password
                $mail->SMTPSecure = 'tls';
                $mail->Port = 587;

                $mail->setFrom('chamathkaa19@gmail.com', 'QA Primo Notifier');
                $mail->addAddress('chamathkaa19@gmail.com');

                $mail->Subject = $emailSubject;
                $mail->Body = $emailBody;

                $mail->send();
                echo "Email sent successfully for item: $item.<br>";
            } catch (Exception $e) {
                echo "Email failed to send for item: $item. Error: {$mail->ErrorInfo}<br>";
            }
        }
    }
} else {
    echo "No sample records found.";
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Sample Expiry Notification</title>
<style>
  #customModal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    overflow: auto;
    background-color: rgba(0, 0, 0, 0.4);
    font-family: 'Segoe UI', sans-serif;
  }

  #modalContent {
    background-color: #fff;
    margin: 10% auto;
    padding: 25px;
    border-radius: 12px;
    width: 90%;
    max-width: 600px;
    box-shadow: 0 5px 25px rgba(0,0,0,0.2);
    font-size: 16px;
    position: relative;
    max-height: 80vh;
    overflow-y: auto;
  }

  #closeBtn {
    position: absolute;
    top: 10px; right: 10px;
    background: transparent;
    border: none;
    font-size: 24px;
    color: #999;
    cursor: pointer;
  }

  #closeBtn:hover {
    color: #333;
  }

  #modalTitle {
    font-weight: 600;
    font-size: 20px;
    margin-bottom: 15px;
    display: flex;
    align-items: center;
  }

  .warning-icon::before {
    content: "⚠️";
    margin-right: 10px;
  }

  .expired-icon::before {
    content: "⛔";
    margin-right: 10px;
  }

  .expired {
    color: #d9534f;
  }

  .warning {
    color: #f0ad4e;
  }

  #modalBody hr {
    border: none;
    border-top: 1px solid #eee;
    margin: 15px 0;
  }

  #modalBody b {
    font-weight: 600;
  }
</style>
</head>
<body>

<?php if (!empty($messages)): ?>
  <div id="customModal">
    <div id="modalContent">
      <button id="closeBtn">&times;</button>
      <div id="modalTitle" class="<?php echo (strpos(implode(' ', $messages), '<b>EXPIRED:</b>') !== false) ? 'expired expired-icon' : 'warning warning-icon'; ?>">
        Sample Expiry Notification
      </div>
      <div id="modalBody">
        <?php echo implode('<hr>', $messages); ?>
      </div>
    </div>
  </div>

  <script>
    document.getElementById('customModal').style.display = 'block';

    document.getElementById('closeBtn').onclick = function () {
      document.getElementById('customModal').style.display = 'none';
    };

    window.onclick = function (event) {
      const modal = document.getElementById('customModal');
      if (event.target === modal) {
        modal.style.display = 'none';
      }
    };
  </script>
<?php endif; ?>

</body>
</html>