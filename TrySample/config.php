<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "data_base_ginger_rental";

define('SUPER_ADMIN_EMAIL', 'admin@example.com');

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
