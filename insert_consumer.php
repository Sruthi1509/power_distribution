<?php
include 'connect.php';

$consumer_id = $_POST['consumer_id'];
$fname = $_POST['fname'];
$mname = $_POST['mname'];
$lname = $_POST['lname'];
$address = $_POST['address'];
$type = $_POST['consumer_type'];
$contact = $_POST['contact_no'];
// Since there is no auto_increment on meter_id
$meter_id = rand(10000, 99999);

$sql1 = "INSERT INTO Consumer (consumer_id, fname, mname, lname, address, consumer_type, contact_no) 
VALUES('$consumer_id','$fname','$mname','$lname','$address','$type','$contact')";

$sql2 = "INSERT INTO Meter (meter_id, installation_date, consumer_id) 
VALUES('$meter_id', CURDATE(), '$consumer_id')";

if (mysqli_query($conn, $sql1)) {
    mysqli_query($conn, $sql2);
    echo "Consumer Added Successfully";
}
else {
    echo "Error: " . mysqli_error($conn);
}
?>

