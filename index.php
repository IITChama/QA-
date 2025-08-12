<?php
$conn = new mysqli("localhost", "root", "", "QAprimo");
$result = $conn->query("SELECT * FROM qa_samples ORDER BY sample_date DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>QA Dashboard</title>
    <style>
        .expired { background-color: #f8d7da; } /* red */
        .soon { background-color: #fff3cd; } /* yellow */
    </style>
</head>
<body>
    <h2>QA Sample Dashboard</h2>
    <a href="add_sample.php">➕ Add New Sample</a><br><br>

    <table border="1" cellpadding="5">
        <tr>
            <th>Item</th><th>File No</th><th>Date</th><th>Primo</th><th>Article name</th>
            <th>Colour</th><th>Paper</th><th>Approval</th><th>Status</th>
        </tr>

        <?php while ($row = $result->fetch_assoc()):
            $days = (strtotime(date("Y-m-d")) - strtotime($row['sample_date'])) / (60*60*24);
            $class = ($days >= 180) ? "expired" : (($days >= 120) ? "soon" : "");
        ?>
        <tr class="<?= $class ?>">
            <td><?= $row['item_name'] ?></td>
            <td><?= $row['file_no'] ?></td>
            <td><?= $row['sample_date'] ?></td>
            <td><?= $row['primo_code'] ?></td>
            <td><?= $row['article_name'] ?></td>
            <td><?= $row['colour'] ?></td>
            <td><?= $row['paper'] ?></td>
            <td><?= $row['approval_status'] ?></td>
            <td>
                <?php
                    if ($days >= 180) echo "❌ Expired";
                    elseif ($days >= 120) echo "⚠️ 4 Month Warning";
                    else echo "✅ OK";
                ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const today = new Date();

    document.querySelectorAll("tr").forEach(row => {
        const dateCell = row.querySelector("td:nth-child(3)");
        if (!dateCell) return;
        
        const enteredDate = new Date(dateCell.textContent);
        const diffTime = Math.abs(today - enteredDate);
        const diffDays = Math.floor(diffTime / (1000 * 60 * 60 * 24));

        if (diffDays === 120) {
            alert("⚠️ 4-Month Reminder: An item is nearing expiry!");
        }
        if (diffDays === 180) {
            alert("❌ WARNING: An item has expired today!");
        }
    });
});
</script>
</html>
