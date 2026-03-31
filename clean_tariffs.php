<?php
include 'connect.php';

// Delete all tariffs except 301 and 302
$res = mysqli_query($conn, "DELETE FROM Tariff WHERE tariff_id NOT IN (301, 302)");

// Show remaining
$res2 = mysqli_query($conn, "SELECT * FROM Tariff");
$data = [];
while ($row = mysqli_fetch_assoc($res2)) {
    $data[] = $row;
}
echo json_encode($data);
?>
