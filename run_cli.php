<?php
$output = shell_exec('c:\xampp\php\php.exe c:\xampp\htdocs\power_distribution\view_bill.php 2>&1');
file_put_contents('c:\xampp\htdocs\power_distribution\out.txt', $output);
echo "done";
?>
