<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include 'connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_tariff'])) {
    $c_type = mysqli_real_escape_string($conn, $_POST['consumer_type']);
    $u_rate = mysqli_real_escape_string($conn, $_POST['unit_rate']);
    $a_charge = mysqli_real_escape_string($conn, $_POST['area_charge']);
    
    $update_query = "UPDATE Tariff SET unit_rate = '$u_rate', area_charge = '$a_charge' WHERE consumer_type = '$c_type'";
    mysqli_query($conn, $update_query);
    header("Location: view_bill.php");
    exit();
}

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
    die("Query failed: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Bill Details</title>

<style>
body {
    font-family: Arial;
    background-color: #f2f7ff;
    text-align: center;
}

table {
    margin: auto;
    margin-top: 20px;
    border-collapse: collapse;
    background: white;
    box-shadow: 0px 0px 10px #ccc;
}

th {
    background-color: #4CAF50;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border: 1px solid #ddd;
}

</style>
</head>

<body>
    <a href="index.php" style="position: absolute; top: 20px; right: 20px; padding: 10px 15px; background-color: #555; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; box-shadow: 0px 0px 5px #ccc;">⬅ Back to Home</a>

<h2>Electricity Bill Details</h2>

<table>
<tr>
<th>Name</th>
<th>Meter ID</th>
<th>Units</th>
<th>Rate</th>
<th>Fixed Charge</th>
<th>Total Bill</th>
</tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    $mname = !empty($row['mname']) ? $row['mname'] . ' ' : '';
    $fullName = trim($row['fname'] . ' ' . $mname . $row['lname']);
    echo "<tr>";
    echo "<td>" . $fullName . "</td>";
    echo "<td>" . $row['meter_id'] . "</td>";
    echo "<td>" . $row['units_consumed'] . "</td>";
    echo "<td>" . $row['unit_rate'] . "</td>";
    echo "<td>" . $row['area_charge'] . "</td>";
    echo "<td>" . $row['bill_amount'] . "</td>";
    echo "</tr>";
}
?>

</table>

<div style="margin: 30px auto; width: 50%; min-width: 400px; text-align: left; padding: 20px; background: white; box-shadow: 0px 0px 10px #ccc; border-radius: 10px;">
    <h3 style="margin-top: 0; color: #333; border-bottom: 2px solid #4CAF50; padding-bottom: 10px;">
        Current Tariff Details 
        <span style="float: right; cursor: pointer; font-size: 16px; background: #eee; padding: 5px 10px; border-radius: 5px;" onclick="document.getElementById('editTariffContainer').style.display='block'" title="Edit">✏️ Edit</span>
    </h3>
    
    <?php
    $tariffs = [];
    $tariff_result = mysqli_query($conn, "SELECT * FROM Tariff ORDER BY consumer_type");
    while ($t_row = mysqli_fetch_assoc($tariff_result)) {
        $tariffs[] = $t_row;
        echo "<p style='font-size: 16px; margin: 10px 0;'><b>" . ucfirst($t_row['consumer_type']) . ":</b> " . $t_row['unit_rate'] . " Rs / unit, " . $t_row['area_charge'] . " Rs Fixed Charge</p>";
    }
    ?>
    
    <div id="editTariffContainer" style="display: none; margin-top: 20px; padding-top: 20px; border-top: 1px solid #ccc;">
        <h4 style="margin-top: 0;">Edit Tariff Values</h4>
        <?php foreach ($tariffs as $t): ?>
            <form method="POST" style="margin-bottom: 15px; background: #f9f9f9; padding: 15px; border-radius: 5px; border: 1px solid #ddd;">
                <input type="hidden" name="consumer_type" value="<?php echo htmlspecialchars($t['consumer_type']); ?>">
                <b style="display: inline-block; width: 100px;"><?php echo ucfirst($t['consumer_type']); ?>:</b>
                <label>Unit Rate: <input type="number" step="0.01" name="unit_rate" value="<?php echo htmlspecialchars($t['unit_rate']); ?>" required style="margin-right: 15px; width: 70px; padding: 5px;"></label>
                <label>Fixed Charge: <input type="number" step="0.01" name="area_charge" value="<?php echo htmlspecialchars($t['area_charge']); ?>" required style="margin-right: 15px; width: 70px; padding: 5px;"></label>
                <button type="submit" name="update_tariff" style="background-color: #4CAF50; color: white; border: none; padding: 6px 15px; cursor: pointer; border-radius: 3px; font-weight: bold;">Save</button>
            </form>
        <?php endforeach; ?>
        <button onclick="document.getElementById('editTariffContainer').style.display='none'" style="background-color: #f44336; color: white; border: none; padding: 6px 15px; cursor: pointer; border-radius: 3px; font-weight: bold; width: 100%;">Close Editor</button>
    </div>
</div>

</body>
</html>