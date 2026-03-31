<?php
include 'connect.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Consumer</title>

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

        .box {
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
            margin: 10px 0;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .result {
            margin-top: 20px;
            background: white;
            padding: 15px;
            width: 300px;
            margin-left: auto;
            margin-right: auto;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #ccc;
            text-align: left;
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

<h2>Search Consumer</h2>

<div class="box">
    <form method="post">
        Enter Consumer ID:
        <input type="number" name="id" required>
        <input type="submit" value="Search">
    </form>
</div>

<?php
if (isset($_POST['id'])) {
    $id = $_POST['id'];

    $result = mysqli_query($conn, "SELECT * FROM Consumer WHERE consumer_id='$id'");

    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $fullName = trim($row['fname'] . ' ' . $row['mname'] . ' ' . $row['lname']);
            echo "<div class='result'>";
            echo "<b>ID:</b> " . $row['consumer_id'] . "<br>";
            echo "<b>Name:</b> " . $fullName . "<br>";
            echo "<b>Address:</b> " . $row['address'] . "<br>";
            echo "<b>Type:</b> " . $row['consumer_type'] . "<br>";
            echo "<b>Contact:</b> " . $row['contact_no'] . "<br>";
            echo "</div>";
        }
    }
    else {
        echo "<div class='result'>No record found ❌</div>";
    }
}
?>

<br>

<a class="back" href="index.php">⬅ Back to Home</a>

</body>
</html>