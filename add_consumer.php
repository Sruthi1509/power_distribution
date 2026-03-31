<!DOCTYPE html>
<html>

<head>
    <title>Add Consumer</title>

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

    <h2>Add Consumer</h2>

    <form method="POST" action="">

        Consumer ID:
        <input type="number" name="consumer_id"><br>

        Fname:
        <input type="text" name="fname" required><br>

        Mname:
        <input type="text" name="mname"><br>

        Lname:
        <input type="text" name="lname" required><br>

        Address:
        <input type="text" name="address"><br>

        Consumer Type:
        <input type="text" name="consumer_type"><br>

        Contact:
        <input type="text" name="contact_no"><br>

        <input type="submit" value="Add Consumer">

    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        include 'connect.php';

        $consumer_id = mysqli_real_escape_string($conn, $_POST['consumer_id']);
        $fname = mysqli_real_escape_string($conn, $_POST['fname']);
        $mname = mysqli_real_escape_string($conn, $_POST['mname']);
        $lname = mysqli_real_escape_string($conn, $_POST['lname']);
        $address = mysqli_real_escape_string($conn, $_POST['address']);
        $type = mysqli_real_escape_string($conn, $_POST['consumer_type']);
        $contact = mysqli_real_escape_string($conn, $_POST['contact_no']);
        
        $meter_id = rand(10000, 99999);

        $sql1 = "INSERT INTO Consumer (consumer_id, fname, mname, lname, address, consumer_type, contact_no) 
        VALUES('$consumer_id','$fname','$mname','$lname','$address','$type','$contact')";

        $sql2 = "INSERT INTO Meter (meter_id, installation_date, consumer_id) 
        VALUES('$meter_id', CURDATE(), '$consumer_id')";

        echo "<div style='margin-top:20px; font-weight:bold; font-size:18px;'>";
        if (mysqli_query($conn, $sql1)) {
            mysqli_query($conn, $sql2);
            echo "<span style='color:green;'>✅ Consumer Added Successfully</span>";
        }
        else {
            echo "<span style='color:red;'>Error: " . mysqli_error($conn) . "</span>";
        }
        echo "</div>";
    }
    ?>

</body>

</html>
