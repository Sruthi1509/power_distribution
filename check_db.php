<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'connect.php';

$query = "
SELECT 
c.fname, c.mname, c.lname,
m.meter_id,
mr.units_consumed,
t.unit_rate,
t.area_charge,
(mr.units_consumed * t.unit_rate + t.area_charge) AS bill_amount
FROM Consumer c
JOIN Meter m ON c.consumer_id = m.consumer_id
JOIN Meter_Reading mr ON m.meter_id = mr.meter_id
JOIN Tariff t ON c.consumer_type = t.consumer_type
GROUP BY c.consumer_id
";

$result = mysqli_query($conn, $query);

if (!$result) {
    die(json_encode(["error" => mysqli_error($conn)]));
}

$rows = [];
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = $row;
}
echo json_encode(["status" => "success", "row_count" => count($rows), "data" => $rows]);
?>
