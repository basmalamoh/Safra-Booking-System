<?php
include "db.php";

$fullname = trim($_POST['fullname'] ?? "");
$email = trim($_POST['email'] ?? "");
$phone = trim($_POST['phone'] ?? "");
$password = trim($_POST['password'] ?? "");

if ($fullname === "" || $email === "" || $phone === "" || $password === "") {
    echo "الرجاء تعبئة كل الحقول";
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "بريد إلكتروني غير صالح";
    exit;
}

$parts = preg_split('/\s+/', $fullname, 2);
$first_name = $parts[0] ?? "";
$last_name = $parts[1] ?? "";

$username = $email;

$stmt = mysqli_prepare($conn, "SELECT user_id FROM user WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if ($res && mysqli_num_rows($res) > 0) {
    echo "هذا البريد مستخدم مسبقًا";
    exit;
}
mysqli_stmt_close($stmt);

$stmt = mysqli_prepare($conn, "SELECT passenger_id FROM passenger WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
if ($res && mysqli_num_rows($res) > 0) {
    echo "هذا البريد مستخدم مسبقًا";
    exit;
}
mysqli_stmt_close($stmt);

$hashed = password_hash($password, PASSWORD_DEFAULT);

mysqli_begin_transaction($conn);

$stmt1 = mysqli_prepare($conn, "INSERT INTO user (username, password, phone_number) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt1, "sss", $username, $hashed, $phone);
if (!mysqli_stmt_execute($stmt1)) {
    mysqli_rollback($conn);
    echo "حدث خطأ أثناء إنشاء الحساب";
    exit;
}
$user_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt1);

$stmt2 = mysqli_prepare($conn, "INSERT INTO passenger (passenger_id, email, first_name, last_name) VALUES (?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt2, "isss", $user_id, $email, $first_name, $last_name);
if (!mysqli_stmt_execute($stmt2)) {
    mysqli_rollback($conn);
    echo "حدث خطأ أثناء إنشاء الحساب";
    exit;
}
mysqli_stmt_close($stmt2);

mysqli_commit($conn);
header("Location: form.php");
exit;
?>
