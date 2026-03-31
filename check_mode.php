<?php
include 'connect.php';
$res = mysqli_query($conn, "SELECT @@sql_mode");
$row = mysqli_fetch_array($res);
echo JSON_ENCODE($row);
?>
