<?php
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$userId         = intval($data['user_id'] ?? 0);
$locationId     = intval($data['location_id'] ?? 0);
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

if ($locationId > 0) {
    $stmt = $conn->prepare("UPDATE silent_zones SET name = ?, address = ?, latitude = ?, longitude = ?, range_metres = ?, silent_mode_type = ? WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ssddisii", $name, $address, $lat, $lng, $rangeMetres, $silentModeType, $locationId, $userId);
    $msg = 'Location updated';
} else {
    $stmt = $conn->prepare("INSERT INTO silent_zones (user_id, name, address, latitude, longitude, range_metres, silent_mode_type) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("issddis", $userId, $name, $address, $lat, $lng, $rangeMetres, $silentModeType);
    $msg = 'Location saved';
}

if ($stmt->execute()) {
    $insertedId = ($locationId > 0) ? $locationId : $conn->insert_id;
    echo json_encode(['success' => true, 'message' => $msg, 'id' => $insertedId]);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
