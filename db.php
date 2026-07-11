<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "safra";
$conn = mysqli_connect($host, $user, $pass, $db);
if (!$conn) {    die("فشل الاتصال: " . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
?>
