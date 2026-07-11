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
$user_id = intval($_SESSION['user_id']);

if ($ticket_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'invalid_payload'], JSON_UNESCAPED_UNICODE);
    exit;
}

// حذف مقيّد بمالك التذكرة
$stmt = mysqli_prepare($conn, "DELETE FROM ticket WHERE ticket_id = ? AND passenger_id = ?");
mysqli_stmt_bind_param($stmt, 'ii', $ticket_id, $user_id);
mysqli_stmt_execute($stmt);
$affected = mysqli_stmt_affected_rows($stmt);
mysqli_stmt_close($stmt);

if ($affected <= 0) {
    http_response_code(404);
    echo json_encode(['error' => 'not_found'], JSON_UNESCAPED_UNICODE);
    exit;
}

echo json_encode(['ok' => true, 'ticket_id' => $ticket_id], JSON_UNESCAPED_UNICODE);
?>

