<?php
require "db.php";
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'not_logged_in'], JSON_UNESCAPED_UNICODE);
    exit;
}

$uid = intval($_SESSION['user_id']);

$sql = "SELECT t.ticket_id, t.qr_code, t.date, t.booking_time, t.status, t.seat_id AS seat,
               tr.trip_id, tr.start_location, tr.end_location, tr.start_time,
               p.first_name, p.last_name
        FROM ticket t
        JOIN trip tr ON tr.trip_id = t.trip_id
        JOIN passenger p ON p.passenger_id = t.passenger_id
        WHERE t.passenger_id = ?
        ORDER BY t.ticket_id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);

$tickets = [];
if ($res) {
    while ($row = mysqli_fetch_assoc($res)) {
        $fullName = trim(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? ''));
        if ($fullName === '') $fullName = 'الراكب';
        $tickets[] = [
            'ticket_id' => (int)$row['ticket_id'],
            'qr_code'   => $row['qr_code'],
            'date'      => $row['date'],
            'booking_time' => $row['booking_time'],
            'status'    => $row['status'],
            'seat'      => $row['seat'],
            'trip_id'   => (int)$row['trip_id'],
            'from'      => $row['start_location'],
            'to'        => $row['end_location'],
            'time'      => $row['start_time'],
            'passenger_name' => $fullName
        ];
    }
}
mysqli_stmt_close($stmt);

echo json_encode(['tickets' => $tickets], JSON_UNESCAPED_UNICODE);
?>
