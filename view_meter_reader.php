<?php
include 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Meter Readers</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f7ff;
            text-align: center;
        }

        h2 {
            margin-top: 30px;
            color: #333;
        }

        table {
            margin: auto;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            box-shadow: 0px 0px 10px #ccc;
        }

        th {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            border: 1px solid #ddd;
        }

        tr:hover {
            background-color: #f5f5f5;
        }

        .back {
            margin-top: 20px;
            display: inline-block;
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        .back:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <a href="index.php" style="position: absolute; top: 20px; right: 20px; padding: 10px 15px; background-color: #555; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0px 0px 5px #ccc;">⬅ Back to Home</a>

<h2>Meter Reader List</h2>

<form method="GET" style="margin-bottom: 20px;">
    <b>Search Meter Reader:</b>
    <input type="number" name="search_id" placeholder="Enter ID" required style="padding:5px; width:150px;">
    <input type="submit" value="Search" style="padding:5px 10px; background:#4CAF50; color:white; border:none; border-radius:3px; cursor:pointer;">
    <a href="view_meter_reader.php" style="padding:5px 10px; background:#f44336; color:white; text-decoration:none; border-radius:3px;">Clear</a>
</form>

<?php
$sql = "SELECT * FROM Meter_reader";
if (isset($_GET['search_id'])) {
    $search_id = $_GET['search_id'];
    $sql .= " WHERE reader_id='$search_id'";
}
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    echo "<table>";
    echo "<tr>
    <th>Reader ID</th>
    <th>Name</th>
    <th>Zone</th>
    <th>Ward</th>
    <th>Locality</th>
    <th>Contact No</th>
    <th>Action</th>
    </tr>";

    while ($row = mysqli_fetch_assoc($result)) 
    {
        $mname = !empty($row['mname']) ? $row['mname'] . ' ' : '';
        $fullName = trim($row['fname'] . ' ' . $mname . $row['lname']);
        echo "<tr>";
        echo "<td>" . $row['reader_id'] . "</td>";
        echo "<td>" . htmlspecialchars($fullName) . "</td>";
        echo "<td>" . htmlspecialchars($row['zone']) . "</td>";
        echo "<td>" . htmlspecialchars($row['ward']) . "</td>";
        echo "<td>" . htmlspecialchars($row['locality']) . "</td>";
        echo "<td>" . htmlspecialchars($row['contact_no']) . "</td>";
        echo "<td><a href='edit_meter_reader.php?id=" . $row['reader_id'] . "' style='padding:5px 10px; background:lightblue; color:#333; text-decoration:none; border-radius:3px; font-weight:bold;'>Edit / Delete</a></td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "<p style='color: red; font-size: 18px; font-weight: bold; margin-top: 30px;'>No results found.</p>";
}
?>

</body>
</html>
