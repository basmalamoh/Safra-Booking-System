<?php
require "db.php";
header('Content-Type: application/json; charset=utf-8');

$mode = $_GET['mode'] ?? '';

if ($mode === 'routes') {
    $sql = "SELECT DISTINCT start_location, end_location FROM trip ORDER BY start_location, end_location";
    $result = mysqli_query($conn, $sql);
    $routes = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $routes[] = [
                'from' => $row['start_location'],
                'to'   => $row['end_location'],
                'label'=> $row['start_location'] . ' - ' . $row['end_location']
            ];
        }
    }
    echo json_encode(['routes' => $routes], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($mode === 'locations') {
    $sql = "SELECT DISTINCT start_location AS loc FROM trip
            UNION
            SELECT DISTINCT end_location AS loc FROM trip
            ORDER BY loc";
    $result = mysqli_query($conn, $sql);
    $locations = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $locations[] = $row['loc'];
        }
    }
    echo json_encode(['locations' => $locations], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($mode === 'times') {
    $from = $_GET['from'] ?? '';
    $to   = $_GET['to'] ?? '';
    $date = $_GET['date'] ?? '';

    $stmt = mysqli_prepare($conn, "SELECT trip_id, bus_id, price, start_time FROM trip WHERE start_location = ? AND end_location = ? ORDER BY start_time");
    mysqli_stmt_bind_param($stmt, 'ss', $from, $to);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $DEFAULT_CAPACITY = 32;
    $times = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $trip_id = (int)$row['trip_id'];
            $bus_id = (int)$row['bus_id'];
            $time = $row['start_time'];

            $capacity = $DEFAULT_CAPACITY; // سعة افتراضية 32 مقعدًا

            $booked = 0;
            if ($date !== '') {
                $stmtCnt = mysqli_prepare($conn, "SELECT COUNT(DISTINCT seat_id) AS cnt FROM ticket WHERE trip_id = ? AND date = ? AND booking_time = ? AND status = 'booked'");
                if ($stmtCnt) {
                    mysqli_stmt_bind_param($stmtCnt, 'iss', $trip_id, $date, $time);
                    mysqli_stmt_execute($stmtCnt);
                    $resCnt = mysqli_stmt_get_result($stmtCnt);
                    if ($resCnt && ($r = mysqli_fetch_assoc($resCnt))) {
                        $booked = intval($r['cnt'] ?? 0);
                    }
                    mysqli_stmt_close($stmtCnt);
                }
            }

            $times[] = [
                'trip_id' => $trip_id,
                'bus_id' => $bus_id,
                'price' => (float)$row['price'],
                'time' => $time,
                'capacity' => $capacity,
                'booked' => $booked,
                'full' => $booked >= $capacity
            ];
        }
    }

    mysqli_stmt_close($stmt);

    echo json_encode(['times' => $times], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($mode === 'reserved') {
    $trip_id = intval($_GET['trip_id'] ?? 0);
    $date = $_GET['date'] ?? '';
    $time = $_GET['time'] ?? '';

    if ($trip_id <= 0 || $date === '' || $time === '') {
        http_response_code(400);
        echo json_encode(['error' => 'invalid_params'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = mysqli_prepare($conn, "SELECT seat_id FROM ticket WHERE trip_id = ? AND date = ? AND booking_time = ? AND status = 'booked'");
    mysqli_stmt_bind_param($stmt, 'iss', $trip_id, $date, $time);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);

    $seats = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $s = trim($row['seat_id'] ?? '');
            if ($s !== '') $seats[] = $s;
        }
    }
    mysqli_stmt_close($stmt);

    echo json_encode(['seats' => $seats], JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'invalid_mode'], JSON_UNESCAPED_UNICODE);
?>
