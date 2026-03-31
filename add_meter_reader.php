<!DOCTYPE html>
<html>

<head>
    <title>Add Meter Reader</title>

    <style>
        body {
            font-family: Arial;
            background-color: #f2f7ff;
            text-align: center;
        }

        form {
            background: white;
            padding: 25px;
            width: 300px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
        }

        input {
            width: 90%;
            padding: 8px;
            margin: 5px;
        }

        button,
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
        }

        button:hover {
            background-color: #45a049;
        }
    </style>
</head>

<body>
    <a href="index.php" style="position: absolute; top: 20px; right: 20px; padding: 10px 15px; background-color: #555; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0px 0px 5px #ccc;">⬅ Back to Home</a>

    <h2>Add Meter Reader</h2>

    <form method="POST" action="">

        Reader ID:
        <input type="number" name="reader_id" required><br>

        Fname:
        <input type="text" name="fname" required><br>

        Mname:
        <input type="text" name="mname"><br>

        Lname:
        <input type="text" name="lname" required><br>

        Zone:
        <input type="text" name="zone"><br>

        Ward:
        <input type="text" name="ward"><br>

        Locality:
        <input type="text" name="locality"><br>

        Contact No:
        <input type="text" name="contact_no"><br>

        <input type="submit" value="Add Meter Reader">

    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include 'connect.php';

        $reader_id = mysqli_real_escape_string($conn, $_POST['reader_id']);
        $fname = mysqli_real_escape_string($conn, $_POST['fname']);
        $mname = mysqli_real_escape_string($conn, $_POST['mname']);
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $zone = mysqli_real_escape_string($conn, $_POST['zone']);
        $ward = mysqli_real_escape_string($conn, $_POST['ward']);
        $locality = mysqli_real_escape_string($conn, $_POST['locality']);
        $contact = mysqli_real_escape_string($conn, $_POST['contact_no']);

        $sql = "INSERT INTO Meter_reader (reader_id, fname, mname, lname, zone, ward, locality, contact_no) 
        VALUES('$reader_id', '$fname', '$mname', '$lname', '$zone', '$ward', '$locality', '$contact')";

        echo "<div style='margin-top:20px; font-weight:bold; font-size:18px;'>";
        if (mysqli_query($conn, $sql)) {
            echo "<span style='color:green;'>✅ Meter Reader Added Successfully</span>";
        }
        else {
            echo "<span style='color:red;'>Error: " . mysqli_error($conn) . "</span>";
        }
        echo "</div>";
    }
    ?>

</body>

</html>
