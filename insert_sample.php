<?php
$conn->set_charset("utf8mb4");

$stmt = $conn->prepare("INSERT INTO qa_samples (
    item_category, file_no, sample_date, primo_code, article_name, colour, paper, embossing,
    thickness, fabric, print_info, customer, customer_item_code, approval_status
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param(
    "ssssssssssssss",
    $item_category, $file_no, $sample_date, $primo_code, $article_name, $colour, $paper, $embossing,
    $thickness, $fabric, $print_info, $customer, $customer_item_code, $approval_status
);

if ($stmt->execute()) {
    echo "✅ Sample added successfully.<br>";
} else {
    echo "❌ Error: " . $stmt->error;
}
$stmt->close();

