<?php
require "db.php";
session_start();
header('Content-Type: application/json; charset=utf-8');

$uid = $_SESSION['user_id'] ?? null;
$username = $_SESSION['username'] ?? '';

$display = '';
if ($uid) {
    $stmt = mysqli_prepare($conn, 'SELECT first_name, last_name FROM passenger WHERE passenger_id = ?');
    mysqli_stmt_bind_param($stmt, 'i', $uid);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    if ($res && ($row = mysqli_fetch_assoc($res))) {
        $fn = trim($row['first_name'] ?? '');
        $ln = trim($row['last_name'] ?? '');
        $full = trim($fn . ' ' . $ln);
        if ($full !== '') $display = $full;
    }
    mysqli_stmt_close($stmt);
}

if ($display === '') {
    $display = $username !== '' ? $username : 'زائر';
}

echo json_encode(['display_name' => $display], JSON_UNESCAPED_UNICODE);
?>
