<?php
$conn = mysqli_connect("localhost", "root", "", "power_distribution");

mysqli_query($conn, "ALTER TABLE Meter_reader DROP COLUMN reader_name, ADD COLUMN fname VARCHAR(20), ADD COLUMN mname VARCHAR(20), ADD COLUMN lname VARCHAR(20)");

$res = mysqli_query($conn, "DESCRIBE Meter_reader");
while ($row = mysqli_fetch_assoc($res)) {
    echo implode(" | ", $row) . "\n";
}
?>
