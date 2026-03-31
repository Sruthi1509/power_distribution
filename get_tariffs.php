<?php
include 'connect.php';
$res = mysqli_query($conn, "SELECT * FROM Tariff");
$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}
echo json_encode($data);
?>
