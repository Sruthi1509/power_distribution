<?php
include 'connect.php';

if (isset($_POST['delete_consumer'])) {
    $c_id = mysqli_real_escape_string($conn, $_POST['consumer_id']);
    
    // Safely delete associated Meter Readings first
    mysqli_query($conn, "DELETE FROM Meter_Reading WHERE meter_id IN (SELECT meter_id FROM Meter WHERE consumer_id = '$c_id')");
    // Delete associated Meters
    mysqli_query($conn, "DELETE FROM Meter WHERE consumer_id = '$c_id'");
    // Delete the consumer
    mysqli_query($conn, "DELETE FROM Consumer WHERE consumer_id = '$c_id'");
    
    header("Location: view_consumer.php");
    exit();
}

if (isset($_POST['update_consumer'])) {
    $c_id = mysqli_real_escape_string($conn, $_POST['consumer_id']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $mname = mysqli_real_escape_string($conn, $_POST['mname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $type = mysqli_real_escape_string($conn, $_POST['consumer_type']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact_no']);

    $query = "UPDATE Consumer SET fname='$fname', mname='$mname', lname='$lname', address='$address', consumer_type='$type', contact_no='$contact' WHERE consumer_id='$c_id'";
    mysqli_query($conn, $query);
    header("Location: view_consumer.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_consumer.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM Consumer WHERE consumer_id='$id'");
$row = mysqli_fetch_assoc($res);

if (!$row) {
    echo "Consumer not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Consumer</title>
    <style>
        body { font-family: Arial; background-color: #f2f7ff; text-align: center; }
        form { background: white; padding: 25px; width: 320px; margin: auto; border-radius: 10px; box-shadow: 0px 0px 10px #ccc; text-align: left; }
        input[type="text"] { width: 90%; padding: 8px; margin: 8px 0; border: 1px solid #ccc; border-radius: 4px; }
        .update-btn { background-color: #4CAF50; color: white; border: none; padding: 10px; width: 48%; border-radius: 5px; cursor: pointer; }
        .delete-btn { background-color: #f44336; color: white; border: none; padding: 10px; width: 48%; border-radius: 5px; cursor: pointer; float: right; }
        .update-btn:hover { background-color: #45a049; }
        .delete-btn:hover { background-color: #da190b; }
    </style>
</head>
<body>
    <a href="view_consumer.php" style="position: absolute; top: 20px; right: 20px; padding: 10px 15px; background-color: #555; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0px 0px 5px #ccc;">⬅ Back</a>
    
    <h2>Edit Consumer (ID: <?php echo htmlspecialchars($row['consumer_id']); ?>)</h2>

    <form method="POST" action="">
        <input type="hidden" name="consumer_id" value="<?php echo htmlspecialchars($row['consumer_id']); ?>">
        
        <b>First Name:</b>
        <input type="text" name="fname" value="<?php echo htmlspecialchars($row['fname']); ?>" required>
        
        <b>Middle Name:</b>
        <input type="text" name="mname" value="<?php echo htmlspecialchars($row['mname']); ?>">
        
        <b>Last Name:</b>
        <input type="text" name="lname" value="<?php echo htmlspecialchars($row['lname']); ?>" required>
        
        <b>Address:</b>
        <input type="text" name="address" value="<?php echo htmlspecialchars($row['address']); ?>">
        
        <b>Consumer Type:</b>
        <input type="text" name="consumer_type" value="<?php echo htmlspecialchars($row['consumer_type']); ?>">
        
        <b>Contact No:</b>
        <input type="text" name="contact_no" value="<?php echo htmlspecialchars($row['contact_no']); ?>">
        
        <div style="margin-top: 15px;">
            <button type="submit" name="update_consumer" class="update-btn">Save Updates</button>
            <button type="submit" name="delete_consumer" class="delete-btn" onclick="return confirm('Are you sure you want to completely delete this consumer and all their meter readings? This cannot be undone.');">Delete</button>
        </div>
    </form>
</body>
</html>
