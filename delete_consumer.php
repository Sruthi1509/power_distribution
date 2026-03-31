<?php
include 'connect.php';
?>

<h2>Delete Consumer</h2>

<form method="post">
Enter Consumer ID:
<input type="number" name="id">
<input type="submit" value="Delete">
</form>

<?php
if(isset($_POST['id'])){
    $id = $_POST['id'];

    mysqli_query($conn, "DELETE FROM Consumer WHERE consumer_id='$id'");

    echo "Deleted Successfully";
}
?>