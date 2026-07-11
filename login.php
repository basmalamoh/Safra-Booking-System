<?php
require "db.php";
session_start();

$email = trim($_POST["email"] ?? "");
$password = trim($_POST["password"] ?? "");

if ($email === "" || $password === "") {
    echo "الرجاء إدخال البريد وكلمة المرور";
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT user_id, username, password FROM user WHERE username = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if (!$res || mysqli_num_rows($res) === 0) {
    echo "البريد غير موجود";
    exit;
}
$user = mysqli_fetch_assoc($res);
mysqli_stmt_close($stmt);

if (!password_verify($password, $user["password"])) {
    echo "كلمة المرور غير صحيحة";
    exit;
}

$_SESSION["user_id"] = $user["user_id"];
$_SESSION["username"] = $user["username"];

header("Location: booking.php");
exit;
?>
