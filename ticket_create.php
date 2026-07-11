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

$trip_id = intval($data['trip_id'] ?? 0);
$date = $data['date'] ?? '';          // YYYY-MM-DD
$booking_time = $data['booking_time'] ?? ''; // HH:MM:SS
$seats = $data['seats'] ?? [];
$passenger_id = intval($_SESSION['user_id']);

if ($trip_id <= 0 || $date === '' || $booking_time === '' || !is_array($seats) || count($seats) === 0) {
    http_response_code(400);
    echo json_encode(['error' => 'invalid_payload'], JSON_UNESCAPED_UNICODE);
    exit;
}

mysqli_begin_transaction($conn);

$placeholders = implode(',', array_fill(0, count($seats), '?'));
$types = 'iss' . str_repeat('s', count($seats));
$sql = "SELECT seat_id FROM ticket WHERE trip_id = ? AND date = ? AND booking_time = ? AND status = 'booked' AND seat_id IN ($placeholders)";
$stmtCheck = mysqli_prepare($conn, $sql);
$bindValues = array_merge([$trip_id, $date, $booking_time], $seats);
$bindParams = [];
$bindParams[] = &$types;
foreach ($bindValues as $i => $v) { $bindParams[] = &$bindValues[$i]; }
call_user_func_array('mysqli_stmt_bind_param', array_merge([$stmtCheck], $bindParams));
mysqli_stmt_execute($stmtCheck);
$res = mysqli_stmt_get_result($stmtCheck);
$conflicts = [];
if ($res) { while ($row = mysqli_fetch_assoc($res)) { $conflicts[] = $row['seat_id']; } }
mysqli_stmt_close($stmtCheck);

if (count($conflicts) > 0) {
    mysqli_rollback($conn);
    http_response_code(409);
    echo json_encode(['error' => 'seat_conflict', 'conflicts' => $conflicts], JSON_UNESCAPED_UNICODE);
    exit;
}

$stmt = mysqli_prepare($conn, "INSERT INTO ticket (qr_code, date, booking_time, status, seat_id, passenger_id, trip_id) VALUES (?, ?, ?, ?, ?, ?, ?)");
$created = [];

foreach ($seats as $seat) {
    $qr = 'ABML-' . str_pad((string)rand(10000, 99999), 5, '0', STR_PAD_LEFT);
    $status = 'booked';
    mysqli_stmt_bind_param($stmt, 'sssssii', $qr, $date, $booking_time, $status, $seat, $passenger_id, $trip_id);
    if (!mysqli_stmt_execute($stmt)) {
        mysqli_rollback($conn);
        http_response_code(500);
        echo json_encode(['error' => 'insert_failed'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    $created[] = ['ticket_id' => mysqli_insert_id($conn), 'qr_code' => $qr, 'seat' => $seat];
}

mysqli_commit($conn);
mysqli_stmt_close($stmt);

echo json_encode(['tickets' => $created], JSON_UNESCAPED_UNICODE);
?>
