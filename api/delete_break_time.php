<?php
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$breakTimeId = intval($data['break_time_id'] ?? 0);
if (!$breakTimeId) {
    echo json_encode(['success' => false, 'message' => 'Invalid break time ID']);
    exit;
}

$stmt = $conn->prepare("DELETE FROM break_times WHERE id = ?");
$stmt->bind_param("i", $breakTimeId);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Break time deleted']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed']);
}
$stmt->close();
$conn->close();
