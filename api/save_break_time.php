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
$breakTimeId = intval($data['break_time_id'] ?? 0);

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

if ($breakTimeId > 0) {
    // Ensure the break time belongs to this user
    $checkBt = $conn->prepare("SELECT id FROM break_times WHERE id = ? AND user_id = ? LIMIT 1");
    $checkBt->bind_param("ii", $breakTimeId, $userId);
    $checkBt->execute();
    $checkBtRes = $checkBt->get_result();
    if (!$checkBtRes || $checkBtRes->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid break time']);
        $checkBt->close();
        $conn->close();
        exit;
    }
    $checkBt->close();

    $stmt = $conn->prepare("UPDATE break_times SET location_id = ?, start_time = ?, end_time = ?, days = ?, mode = ? WHERE id = ?");
    $stmt->bind_param("issssi", $locationId, $startTime, $endTime, $days, $mode, $breakTimeId);
} else {
    $stmt = $conn->prepare("INSERT INTO break_times (user_id, location_id, start_time, end_time, days, mode) VALUES (?,?,?,?,?,?)");
    $stmt->bind_param("iissss", $userId, $locationId, $startTime, $endTime, $days, $mode);
}

if ($stmt->execute()) {
    $resId = ($breakTimeId > 0) ? $breakTimeId : $conn->insert_id;
    echo json_encode(['success' => true, 'message' => 'Break time saved', 'id' => $resId]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
