<?php
include 'connect.php';

if (isset($_POST['delete_reader'])) {
    $r_id = mysqli_real_escape_string($conn, $_POST['reader_id']);
    
    // Unlink the meter reader from past readings to preserve the reading history
    mysqli_query($conn, "UPDATE Meter_Reading SET reader_id = NULL WHERE reader_id = '$r_id'");
    
    // Delete the meter reader
    mysqli_query($conn, "DELETE FROM Meter_reader WHERE reader_id = '$r_id'");
    
    header("Location: view_meter_reader.php");
    exit();
}

if (isset($_POST['update_reader'])) {
    $r_id = mysqli_real_escape_string($conn, $_POST['reader_id']);
    $fname = mysqli_real_escape_string($conn, $_POST['fname']);
    $mname = mysqli_real_escape_string($conn, $_POST['mname']);
    $lname = mysqli_real_escape_string($conn, $_POST['lname']);
    $zone = mysqli_real_escape_string($conn, $_POST['zone']);
    $ward = mysqli_real_escape_string($conn, $_POST['ward']);
    $locality = mysqli_real_escape_string($conn, $_POST['locality']);
    $contact = mysqli_real_escape_string($conn, $_POST['contact_no']);

    $query = "UPDATE Meter_reader SET fname='$fname', mname='$mname', lname='$lname', zone='$zone', ward='$ward', locality='$locality', contact_no='$contact' WHERE reader_id='$r_id'";
    mysqli_query($conn, $query);
    header("Location: view_meter_reader.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: view_meter_reader.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$res = mysqli_query($conn, "SELECT * FROM Meter_reader WHERE reader_id='$id'");
$row = mysqli_fetch_assoc($res);

if (!$row) {
    echo "Meter Reader not found!";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Meter Reader</title>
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
    <a href="view_meter_reader.php" style="position: absolute; top: 20px; right: 20px; padding: 10px 15px; background-color: #555; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0px 0px 5px #ccc;">⬅ Back</a>
    
    <h2>Edit Meter Reader (ID: <?php echo htmlspecialchars($row['reader_id']); ?>)</h2>

    <form method="POST" action="">
        <input type="hidden" name="reader_id" value="<?php echo htmlspecialchars($row['reader_id']); ?>">
        
        <b>First Name:</b>
        <input type="text" name="fname" value="<?php echo htmlspecialchars($row['fname']); ?>" required>
        
        <b>Middle Name:</b>
        <input type="text" name="mname" value="<?php echo htmlspecialchars($row['mname']); ?>">
        
        <b>Last Name:</b>
        <input type="text" name="lname" value="<?php echo htmlspecialchars($row['lname']); ?>" required>
        
        <b>Zone:</b>
        <input type="text" name="zone" value="<?php echo htmlspecialchars($row['zone']); ?>">
        
        <b>Ward:</b>
        <input type="text" name="ward" value="<?php echo htmlspecialchars($row['ward']); ?>">
        
        <b>Locality:</b>
        <input type="text" name="locality" value="<?php echo htmlspecialchars($row['locality']); ?>">
        
        <b>Contact No:</b>
        <input type="text" name="contact_no" value="<?php echo htmlspecialchars($row['contact_no']); ?>">
        
        <div style="margin-top: 15px;">
            <button type="submit" name="update_reader" class="update-btn">Save Updates</button>
            <button type="submit" name="delete_reader" class="delete-btn" onclick="return confirm('Are you sure you want to delete this meter reader instance?');">Delete</button>
        </div>
    </form>
</body>
</html>
