<?php
$conn = mysqli_connect("localhost", "root", "", "power_distribution");
$res = mysqli_query($conn, "SHOW CREATE TABLE Meter_reader");
$row = mysqli_fetch_row($res);
echo $row[1];
?>
