<?php
include 'db.php'; // your database connection

$username = "QAadmin";   // ✏️ Change to your desired username
$password = "QA1234##";    // ✏️ Change to your desired password

// Hash the password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if admin already exists
$stmt = $conn->prepare("SELECT * FROM admins WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Admin user already exists!";
} else {
    // Insert new admin
    $stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);
    
    if ($stmt->execute()) {
        echo "✅ Admin user added successfully!";
    } else {
        echo "❌ Error: " . $stmt->error;
    }
}

$conn->close();
?>
