<?php
$conn = mysqli_connect("localhost","root","","power_distribution");

if(!$conn){
    die("Connection failed: " . mysqli_connect_error());
}
?>