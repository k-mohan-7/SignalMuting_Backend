<?php
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$userId         = intval($data['user_id'] ?? 0);
$name           = trim($data['name'] ?? '');
$address        = trim($data['address'] ?? '');
$lat            = floatval($data['lat'] ?? 0);
$lng            = floatval($data['lng'] ?? 0);
$rangeMetres    = intval($data['range_metres'] ?? 100);
$silentModeType = trim($data['silent_mode_type'] ?? 'silent');

if (!$userId || !$name) {
    echo json_encode(['success' => false, 'message' => 'User ID and name required']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO silent_zones (user_id, name, address, latitude, longitude, range_metres, silent_mode_type) VALUES (?,?,?,?,?,?,?)");
$stmt->bind_param("issddis", $userId, $name, $address, $lat, $lng, $rangeMetres, $silentModeType);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Location saved', 'id' => $conn->insert_id]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
