<?php
$host = "localhost";
$user = "root";
$password = "";
$db = "qaprimo";

// Create connection
$conn = new mysqli($host, $user, $password, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from form
// Only run this if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Get data from form safely
    $item_category = $_POST['item_category'] ?? '';
    $file_no = $_POST['file_no'] ?? '';
    $sample_date = $_POST['date'] ?? '';
    $primo_code = $_POST['primo_code'] ?? '';
    $article_name = $_POST['article_name'] ?? ''; 
    $colour = $_POST['colour'] ?? '';
    $paper = $_POST['paper'] ?? '';
    $embossing = $_POST['embossing'] ?? '';
    $thickness = $_POST['thickness'] ?? '';
    $fabric = $_POST['fabric'] ?? '';
    $print_info = $_POST['print_info'] ?? '';
    $customer = $_POST['customer'] ?? '';
    $customer_item_code = $_POST['customer_item_code'] ?? '';
    $approval_status = $_POST['approval_status'] ?? '';

    // Insert into database
    $sql = "INSERT INTO qa_samples (
        item_category, file_no, sample_date, primo_code, article_name, colour, paper, embossing,
        thickness, fabric, print_info, customer, customer_item_code, approval_status
    ) VALUES (
        '$item_category', '$file_no', '$sample_date', '$primo_code', '$article_name', '$colour', '$paper', '$embossing',
        '$thickness', '$fabric', '$print_info', '$customer', '$customer_item_code', '$approval_status'
    )";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Sample added successfully.<br>";
        echo "<a href='add_sample.php'>➕ Add Another</a> | <a href='dashboard.php'>📊 View Dashboard</a>";
    } else {
        echo "❌ Error: " . $conn->error;
    }

} else {
    echo "⛔ Please submit the form first.";
}

$conn->close();
?>