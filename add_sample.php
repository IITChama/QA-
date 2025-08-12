<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Add QA Sample</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #045355 ;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: #fff;
            padding: 25px 40px;
            box-shadow: 0 0 15px  #eaebe4ff;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
            color: #555;
        }

        input[type="text"],
        input[type="date"],
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        select {
            background-color:  #fff;
        }

        button {
            margin-top: 25px;
            width: 100%;
            padding: 12px;
            background-color:  #045355;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        button:hover {
            background-color: #218838;
        }

        .required:after {
            content: "*";
            color: red;
        }
    </style>
</head>
<body>
    <a href="dashboard.php" class="dashboard-btn">← Back to Dashboard</a>
    <div class="container">
        <h2>Add New QA Sample</h2>
        <form method="POST" action="save_sample.php">
            <label class="required">Item Category:</label>
            <select name="item_category" required>
                <option value="">-- Select Category --</option>
                <option>INSOLE</option>
                <option>SCHOOL SHOE</option>
                <option>GUCCY</option>
                <option>SANDWICH</option>
                <option>STND-TURKY-SLKY-ULTA</option>
                <option>UPPER</option>
                <option>LINNING</option>
                <option>USTY-FS</option>
                <option>SEATT C-BOAT M</option>
                <option>CC-H-TOP-PU</option>
                <option>BAG-JAPAN-SUPER</option>
                <option>FALASH-VINO</option>
                <option>FLOORIN-CARPET</option>
                <option>FOAMTECH-WOLLCOVER</option>
            </select>

            <label class="required">File No:</label>
            <input type="text" name="file_no" required>

            <label ></label>Date:</label>
            <input type="date" name="date" >

            <label>Primo Code:</label>
            <input type="text" name="primo_code">

            <label>Article Name:</label>
            <input type="text" name="article_name">

            <label>Colour:</label>
            <input type="text" name="colour">

            <label>Paper:</label>
            <input type="text" name="paper">

            <label>Embossing:</label>
            <input type="text" name="embossing">

            <label>Thickness:</label>
            <input type="text" name="thickness">

            <label>Fabric:</label>
            <input type="text" name="fabric">

            <label>Print:</label>
            <input type="text" name="print_info">

            <label>Customer:</label>
            <input type="text" name="customer">

            <label>Customer Item Code:</label>
            <input type="text" name="customer_item_code">

            <label>Approval Status:</label>
            <select name="approval_status">
                <option>Approved</option>
                <option>Pending</option>
            </select>

            <button type="submit">Save Sample</button>
        </form>
    </div>
</body>
</html>

