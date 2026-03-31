<?php
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_readings'])) {
    foreach ($_POST['reading_id'] as $consumer_id => $r_id) {
        $r_date = $_POST['reading_date'][$consumer_id];
        $u_consumed = $_POST['units_consumed'][$consumer_id];
        $reader_id = isset($_POST['reader_id'][$consumer_id]) ? $_POST['reader_id'][$consumer_id] : '';
        $posted_meter_id = isset($_POST['meter_id'][$consumer_id]) ? $_POST['meter_id'][$consumer_id] : '';

        if (!empty($r_id) && !empty($u_consumed)) {
            // Find or create meter
            $meter_q = mysqli_query($conn, "SELECT meter_id FROM Meter WHERE consumer_id='$consumer_id'");
            if (mysqli_num_rows($meter_q) > 0) {
                $m_row = mysqli_fetch_assoc($meter_q);
                $old_meter_id = $m_row['meter_id'];

                if (!empty($posted_meter_id) && $posted_meter_id != $old_meter_id) {
                    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=0");
                    mysqli_query($conn, "UPDATE Meter SET meter_id='$posted_meter_id' WHERE consumer_id='$consumer_id'");
                    mysqli_query($conn, "UPDATE Meter_Reading SET meter_id='$posted_meter_id' WHERE meter_id='$old_meter_id'");
                    mysqli_query($conn, "SET FOREIGN_KEY_CHECKS=1");
                    $meter_id = $posted_meter_id;
                }
                else {
                    $meter_id = $old_meter_id;
                }
            }
            else {
                $meter_id = !empty($posted_meter_id) ? $posted_meter_id : rand(10000, 99999);
                mysqli_query($conn, "INSERT INTO Meter (meter_id, installation_date, consumer_id) VALUES ('$meter_id', CURDATE(), '$consumer_id')");
            }

            // Check if reading exists
            $check = mysqli_query($conn, "SELECT * FROM Meter_Reading WHERE meter_id='$meter_id'");
            if (mysqli_num_rows($check) > 0) {
                // Update
                $sql = "UPDATE Meter_Reading SET reading_id='$r_id', reading_date='$r_date', units_consumed='$u_consumed', reader_id=" . (!empty($reader_id) ? "'$reader_id'" : "NULL") . " WHERE meter_id='$meter_id'";
                mysqli_query($conn, $sql);
            }
            else {
                // Insert
                $sql = "INSERT INTO Meter_Reading (reading_id, reading_date, units_consumed, meter_id, reader_id) VALUES ('$r_id', '$r_date', '$u_consumed', '$meter_id', " . (!empty($reader_id) ? "'$reader_id'" : "NULL") . ")";
                mysqli_query($conn, $sql);
            }
        }
    }
    header("Location: add_reading.php");
    exit();
}

$edit_mode = isset($_GET['edit']) && $_GET['edit'] == 'true';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Reading Values</title>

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
        
        input[type="text"], input[type="number"], input[type="date"] {
            width: 100px;
            padding: 5px;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background-color: #4CAF50;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #45a049;
        }
        
        .top-action {
            margin: 20px 0;
        }
    </style>
</head>

<body>
    <a href="index.php" style="position: absolute; top: 20px; right: 20px; padding: 10px 15px; background-color: #555; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0px 0px 5px #ccc;">⬅ Back to Home</a>

<h2>Consumer Reading Details</h2>

<div class="top-action">
    <?php if (!$edit_mode): ?>
        <a href="add_reading.php?edit=true" class="btn">✏️ Edit Readings</a>
    <?php
else: ?>
        <a href="add_reading.php" class="btn" style="background-color: #f44336;">Cancel Edit</a>
    <?php
endif; ?>
</div>

<form method="POST" action="add_reading.php">
    <table>
        <tr>
            <th>Consumer ID</th>
            <th>Meter ID</th>
            <th>Reading ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Type</th>
            <th>Contact</th>
            <th>Reading Date</th>
            <th>Units Consumed</th>
        </tr>

        <?php
$query = "
            SELECT 
                c.consumer_id, c.fname, c.mname, c.lname, c.address, c.consumer_type, c.contact_no,
                m.meter_id,
                mr.reading_id, mr.reading_date, mr.units_consumed
            FROM Consumer c
            LEFT JOIN Meter m ON c.consumer_id = m.consumer_id
            LEFT JOIN Meter_Reading mr ON m.meter_id = mr.meter_id
        ";
$result = mysqli_query($conn, $query);

while ($row = mysqli_fetch_assoc($result)) {
    $fullName = trim($row['fname'] . ' ' . $row['mname'] . ' ' . $row['lname']);
    $consumer_id = $row['consumer_id'];
    $meter_id = $row['meter_id'];

    echo "<tr>";
    echo "<td>" . $consumer_id . "</td>";

    if ($edit_mode) {
        // Provide an input for meter_id so it can be updated
        if ($meter_id) {
            echo "<td><input type='number' name='meter_id[$consumer_id]' value='" . $meter_id . "'></td>";
        }
        else {
            echo "<td><input type='number' name='meter_id[$consumer_id]' placeholder='e.g. 12345'></td>";
        }
        echo "<td><input type='number' name='reading_id[$consumer_id]' value='" . $row['reading_id'] . "'></td>";
    }
    else {
        echo "<td>" . $meter_id . "</td>";
        echo "<td>" . $row['reading_id'] . "</td>";
    }

    echo "<td>" . $fullName . "</td>";
    echo "<td>" . $row['address'] . "</td>";
    echo "<td>" . $row['consumer_type'] . "</td>";
    echo "<td>" . $row['contact_no'] . "</td>";

    if ($edit_mode) {
        echo "<td><input type='date' name='reading_date[$consumer_id]' value='" . $row['reading_date'] . "'></td>";
        echo "<td><input type='number' name='units_consumed[$consumer_id]' value='" . $row['units_consumed'] . "'></td>";
    }
    else {
        echo "<td>" . $row['reading_date'] . "</td>";
        echo "<td>" . $row['units_consumed'] . "</td>";
    }

    echo "</tr>";
}
?>
    </table>
    
    <?php if ($edit_mode): ?>
        <br>
        <button type="submit" name="submit_readings" class="btn">Submit Readings</button>
    <?php
endif; ?>
</form>

</body>
</html>
