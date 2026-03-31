<?php
$conn = mysqli_connect("localhost", "root", "", "power_distribution");
$tables = ['Consumer', 'Meter', 'Meter_Reading', 'Tariff', 'Meter_reader'];
foreach ($tables as $t) {
    echo "TABLE: $t\n";
    $res = mysqli_query($conn, "DESCRIBE $t");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            echo implode(" | ", $row) . "\n";
        }
    }
    else {
        echo mysqli_error($conn) . "\n";
    }
}
?>
