<?php
include 'connect.php';

$reader_id = $_POST['reader_id'];
$fname = $_POST['fname'];
$mname = $_POST['mname'];
$lname = $_POST['lname'];
$zone = $_POST['zone'];
$ward = $_POST['ward'];
$locality = $_POST['locality'];
$contact = $_POST['contact_no'];

$sql = "INSERT INTO Meter_reader (reader_id, fname, mname, lname, zone, ward, locality, contact_no) 
VALUES('$reader_id', '$fname', '$mname', '$lname', '$zone', '$ward', '$locality', '$contact')";

if (mysqli_query($conn, $sql)) {
    echo "Meter Reader Added Successfully";
}
else {
    echo "Error: " . mysqli_error($conn);
}
?>
