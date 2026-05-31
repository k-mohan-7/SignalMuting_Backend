<?php
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$userId    = intval($data['user_id'] ?? 0);
$locationId = intval($data['location_id'] ?? 0);
$startTime = trim($data['start_time'] ?? '');
$endTime   = trim($data['end_time'] ?? '');
$days      = trim($data['days'] ?? '');
$mode      = trim($data['mode'] ?? 'normal');

if (!$userId || !$locationId || !$startTime || !$endTime || !$days) {
    echo json_encode(['success' => false, 'message' => 'All fields required']);
    exit;
}

// Ensure the location belongs to this user
$check = $conn->prepare("SELECT id FROM silent_zones WHERE id = ? AND user_id = ? LIMIT 1");
$check->bind_param("ii", $locationId, $userId);
$check->execute();
$checkRes = $check->get_result();
if (!$checkRes || $checkRes->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid location']);
    $check->close();
    $conn->close();
    exit;
}
$check->close();

$stmt = $conn->prepare("INSERT INTO break_times (user_id, location_id, start_time, end_time, days, mode) VALUES (?,?,?,?,?,?)");
$stmt->bind_param("iissss", $userId, $locationId, $startTime, $endTime, $days, $mode);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Break time saved', 'id' => $conn->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
