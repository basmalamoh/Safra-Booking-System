<?php
require "db.php";
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'not_logged_in'], JSON_UNESCAPED_UNICODE);
    exit;
}

$input = file_get_contents('php://input');
$data = json_decode($input, true);

$ticket_id = intval($data['ticket_id'] ?? 0);
$new_seat = trim($data['seat'] ?? '');
$user_id = intval($_SESSION['user_id']);

if ($ticket_id <= 0 || $new_seat === '') {
    http_response_code(400);
    echo json_encode(['error' => 'invalid_payload'], JSON_UNESCAPED_UNICODE);
    exit;
}

// جلب معلومات التذكرة للتحقق من الملكية ومعرفة الرحلة والوقت
$stmt = mysqli_prepare($conn, "SELECT trip_id, date, booking_time, seat_id FROM ticket WHERE ticket_id = ? AND passenger_id = ?");
mysqli_stmt_bind_param($stmt, 'ii', $ticket_id, $user_id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$row = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$row) {
    http_response_code(404);
    echo json_encode(['error' => 'not_found'], JSON_UNESCAPED_UNICODE);
    exit;
}

$trip_id = intval($row['trip_id']);
$date = $row['date'];
$time = $row['booking_time'];

// إذا المقعد الجديد نفس القديم، نرجع نجاح سريع
if (strcasecmp($row['seat_id'], $new_seat) === 0) {
    echo json_encode(['ok' => true, 'seat' => $new_seat], JSON_UNESCAPED_UNICODE);
    exit;
}

// تحقق عدم وجود حجز آخر لنفس المقعد
$stmt2 = mysqli_prepare($conn, "SELECT COUNT(*) AS cnt FROM ticket WHERE trip_id = ? AND date = ? AND booking_time = ? AND status = 'booked' AND seat_id = ? AND ticket_id <> ?");
mysqli_stmt_bind_param($stmt2, 'isssi', $trip_id, $date, $time, $new_seat, $ticket_id);
mysqli_stmt_execute($stmt2);
$res2 = mysqli_stmt_get_result($stmt2);
$conflict = 0;
if ($res2 && ($r = mysqli_fetch_assoc($res2))) { $conflict = intval($r['cnt']); }
mysqli_stmt_close($stmt2);

if ($conflict > 0) {
    http_response_code(409);
    echo json_encode(['error' => 'seat_conflict', 'conflicts' => [$new_seat]], JSON_UNESCAPED_UNICODE);
    exit;
}

// تنفيذ التعديل
$stmt3 = mysqli_prepare($conn, "UPDATE ticket SET seat_id = ? WHERE ticket_id = ? AND passenger_id = ?");
mysqli_stmt_bind_param($stmt3, 'sii', $new_seat, $ticket_id, $user_id);
mysqli_stmt_execute($stmt3);
$affected = mysqli_stmt_affected_rows($stmt3);
mysqli_stmt_close($stmt3);

if ($affected <= 0) {
    http_response_code(500);
    echo json_encode(['error' => 'update_failed'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok' => true, 'seat' => $new_seat], JSON_UNESCAPED_UNICODE);
?>
