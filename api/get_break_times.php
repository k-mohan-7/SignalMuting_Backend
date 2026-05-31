<?php
require_once 'config/db.php';

$userId = intval($_GET['user_id'] ?? 0);
$locationId = intval($_GET['location_id'] ?? 0);
if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Invalid user']);
    exit;
}

if ($locationId > 0) {
    $stmt = $conn->prepare(
        "SELECT bt.id, bt.start_time, bt.end_time, bt.days, bt.mode, bt.location_id, sz.name AS location_name\n" .
        "FROM break_times bt\n" .
        "LEFT JOIN silent_zones sz ON sz.id = bt.location_id\n" .
        "WHERE bt.user_id = ? AND bt.location_id = ?\n" .
        "ORDER BY bt.start_time"
    );
    $stmt->bind_param("ii", $userId, $locationId);
} else {
    $stmt = $conn->prepare(
        "SELECT bt.id, bt.start_time, bt.end_time, bt.days, bt.mode, bt.location_id, sz.name AS location_name\n" .
        "FROM break_times bt\n" .
        "LEFT JOIN silent_zones sz ON sz.id = bt.location_id\n" .
        "WHERE bt.user_id = ?\n" .
        "ORDER BY bt.start_time"
    );
    $stmt->bind_param("i", $userId);
}
$stmt->execute();
$result = $stmt->get_result();

$breaks = [];
while ($row = $result->fetch_assoc()) {
    $breaks[] = $row;
}

echo json_encode(['success' => true, 'data' => $breaks]);
$stmt->close();
$conn->close();
