<?php
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$userId      = intval($data['user_id'] ?? 0);
$fullName    = trim($data['full_name'] ?? '');
$city        = trim($data['city'] ?? '');
$lat         = floatval($data['lat'] ?? 0);
$lng         = floatval($data['lng'] ?? 0);
$outsideMode = trim($data['outside_mode'] ?? 'normal');
$breakMode   = trim($data['break_mode'] ?? 'normal');

if (!$userId) {
    echo json_encode(['success' => false, 'message' => 'Invalid user']);
    exit;
}

$check = $conn->prepare("SELECT id FROM user_profiles WHERE user_id = ?");
$check->bind_param("i", $userId);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    $check->close();
    $stmt = $conn->prepare("UPDATE user_profiles SET full_name=?, city=?, latitude=?, longitude=?, outside_mode=?, break_mode=? WHERE user_id=?");
    $stmt->bind_param("ssddssi", $fullName, $city, $lat, $lng, $outsideMode, $breakMode, $userId);
} else {
    $check->close();
    $stmt = $conn->prepare("INSERT INTO user_profiles (user_id, full_name, city, latitude, longitude, outside_mode, break_mode) VALUES (?,?,?,?,?,?,?)");
    $stmt->bind_param("issddss", $userId, $fullName, $city, $lat, $lng, $outsideMode, $breakMode);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Profile saved']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed: ' . $stmt->error]);
}
$stmt->close();
$conn->close();
