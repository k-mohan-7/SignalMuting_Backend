<?php
require_once 'config/db.php';

$userId = intval($_GET['user_id'] ?? 0);
if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Invalid user']);
    exit;
}

$stmt = $conn->prepare("SELECT id, name, address, latitude, longitude, range_metres, silent_mode_type, is_active FROM silent_zones WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$zones = [];
while ($row = $result->fetch_assoc()) {
    $zones[] = $row;
}

echo json_encode(['success' => true, 'data' => $zones]);
$stmt->close();
$conn->close();
