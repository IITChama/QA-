

<?php
// Database connection
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'qaprimo';

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']); // sanitize id as integer
    $conn->query("DELETE FROM qa_samples WHERE id = $delete_id");
    // Redirect to avoid resubmission on refresh
    header("Location: " . strtok($_SERVER["REQUEST_URI"], '?'));
    exit();
}

// Get filter inputs
$category = isset($_GET['category']) ? $_GET['category'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';
$file_no = isset($_GET['file_no']) ? $_GET['file_no'] : '';
$colour = isset($_GET['colour']) ? $_GET['colour'] : '';
$thickness = isset($_GET['thickness']) ? $_GET['thickness'] : '';

// Fetch categories
$categoryResult = $conn->query("SELECT DISTINCT item_category FROM qa_samples ORDER BY item_category ASC");

// Build WHERE clause
$whereClauses = [];
if ($category !== 'all' && $category !== '') {
    $safeCategory = $conn->real_escape_string($category);
    $whereClauses[] = "item_category = '$safeCategory'";
}
if (!empty($search)) {
    $safeSearch = $conn->real_escape_string($search);
    $whereClauses[] = "(item_name LIKE '%$safeSearch%' OR primo_code LIKE '%$safeSearch%')";
}
if (!empty($file_no)) {
    $safeFileNo = $conn->real_escape_string($file_no);
    $whereClauses[] = "file_no LIKE '%$safeFileNo%'";
}
if (!empty($colour)) {
    $safeColour = $conn->real_escape_string($colour);
    $whereClauses[] = "colour LIKE '%$safeColour%'";
}
if (!empty($thickness)) {
    $safeThickness = $conn->real_escape_string($thickness);
    $whereClauses[] = "thickness LIKE '%$safeThickness%'";
}

$whereSQL = (count($whereClauses) > 0) ? 'WHERE ' . implode(' AND ', $whereClauses) : '';
$sql = "SELECT *, DATEDIFF(CURDATE(), sample_date) AS age_in_days FROM qa_samples $whereSQL ORDER BY sample_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>QA Sample Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding-top: 110px;
        }

        .top-bar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background-color: #086842ff;
            color: white;
            padding: 15px 20px;
            z-index: 999;
        }

        .top-bar h2 {
            margin: 0 0 10px;
            font-size: 20px;
        }

        .filter-form {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .filter-form select,
        .filter-form input {
            padding: 6px 10px;
            font-size: 14px;
        }

        .filter-form button {
            padding: 7px 14px;
            font-size: 14px;
            cursor: pointer;
            background-color: #118255ff;
            color: white;
            border: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #444;
            color: white;
        }

        .expired-red {
            background-color: #db0707ff;
        }

        .expired-yellow {
            background-color: #e3f20dff;
        }

        a.delete-btn {
            color: red;
            font-weight: bold;
            text-decoration: none;
        }


  #printBtn {
    position: fixed;
    bottom: 20px;
    right: 20px;
    padding: 10px 20px;
    background-color: #4CAF50;
    color: white;
    border: none;
    font-size: 16px;
    cursor: pointer;
    border-radius: 8px;
    z-index: 999;
    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
  }

  #printBtn:hover {
    background-color: #45a049;
  }

  @media print {
    #printBtn {
      display: none;
    }

    @page {
      size: A3 portrait; /* or 'A3 landscape' */
      margin: 1cm;
    }

    body {
      -webkit-print-color-adjust: exact; /* Keep colors in print */
    }
  }
</style>

    </style>
</head>
<body>
<a href="dashboard.php" class="dashboard-btn">← Back to Dashboard</a>
<div class="top-bar">
    <h2>Quality Assurance Department</h2>
    <form class="filter-form" method="get" action="">
        <select name="category">
            <option value="all">All Categories</option>
            <?php while ($catRow = $categoryResult->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($catRow['item_category']) ?>"
                    <?= ($category == $catRow['item_category']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($catRow['item_category']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <input type="text" name="search" placeholder="Item or Primo Code" value="<?= htmlspecialchars($search) ?>">
        <input type="text" name="file_no" placeholder="File No" value="<?= htmlspecialchars($file_no) ?>">
        <input type="text" name="colour" placeholder="Colour" value="<?= htmlspecialchars($colour) ?>">
        <input type="text" name="thickness" placeholder="Thickness" value="<?= htmlspecialchars($thickness) ?>">
        <button type="submit">Search</button>
    </form>
</div>

<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>File No</th>
        <th>Sample Date</th>
        <th>Primo Code</th>
        <th>Article Name</th>
        <th>Colour</th>
        <th>Paper</th>
        <th>Embossing</th>
        <th>Thickness</th>
        <th>Fabric</th>
        <th>Print Info</th>
        <th>Customer</th>
        <th>Customer Item Code</th>
        <th>Approval Status</th>
        <th>Created At</th>
        <th>Item Category</th>
        <th>Age (Days)</th>
        <th>Delete</th>
    </tr>
    </thead>
    <tbody>
    <?php if ($result && $result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
            <?php
            $age = $row['age_in_days'];
            $row_class = '';
            if ($age >= 180) $row_class = 'expired-red';
            elseif ($age >= 120) $row_class = 'expired-yellow';
            ?>
            <tr class="<?= $row_class ?>">
                <td><?= htmlspecialchars($row['id']) ?></td>
                <td><?= htmlspecialchars($row['file_no']) ?></td>
                <td><?= htmlspecialchars($row['sample_date']) ?></td>
                <td><?= htmlspecialchars($row['primo_code']) ?></td>
                <td><?= htmlspecialchars($row['article_name']) ?></td>
                <td><?= htmlspecialchars($row['colour']) ?></td>
                <td><?= htmlspecialchars($row['paper']) ?></td>
                <td><?= htmlspecialchars($row['embossing']) ?></td>
                <td><?= htmlspecialchars($row['thickness']) ?></td>
                <td><?= htmlspecialchars($row['fabric']) ?></td>
                <td><?= htmlspecialchars($row['print_info']) ?></td>
                <td><?= htmlspecialchars($row['customer']) ?></td>
                <td><?= htmlspecialchars($row['customer_item_code']) ?></td>
                <td><?= htmlspecialchars($row['approval_status']) ?></td>
                <td><?= htmlspecialchars($row['created_at']) ?></td>
                <td><?= htmlspecialchars($row['item_category']) ?></td>
                <td><?= $age ?></td>
                <td>
                    <a href="?<?= http_build_query(array_merge($_GET, ['delete_id' => $row['id']])) ?>"
                       onclick="return confirm('Are you sure you want to delete this record?');"
                       class="delete-btn">Delete</a>
                </td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr><td colspan="18" style="text-align:center;">No records found</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<button onclick="window.print()" id="printBtn">🖨️ Print</button>


</body>
</html>
