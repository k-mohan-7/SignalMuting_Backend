<?php
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$locationId = intval($data['location_id'] ?? 0);
$isActive   = intval($data['is_active'] ?? 0);

if (!$locationId) {
    echo json_encode(['success' => false, 'message' => 'Invalid location ID']);
    exit;
}

$stmt = $conn->prepare("UPDATE silent_zones SET is_active = ? WHERE id = ?");
$stmt->bind_param("ii", $isActive, $locationId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Zone updated']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed']);
}
$stmt->close();
$conn->close();
