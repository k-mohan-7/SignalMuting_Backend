<?php
require_once 'config/db.php';

$data = json_decode(file_get_contents('php://input'), true);
if (!$data) $data = $_POST;

$username = trim($data['username'] ?? '');
$password = $data['password'] ?? '';

if (!$username || !$password) {
    echo json_encode(['success' => false, 'message' => 'Username and password required']);
    exit;
}

$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $username, $username);
$stmt->execute();
$stmt->bind_result($id, $uname, $hash);
if ($stmt->fetch() && password_verify($password, $hash)) {
    $stmt->close();
    $token = bin2hex(random_bytes(32));
    $upd = $conn->prepare("UPDATE users SET token = ? WHERE id = ?");
    $upd->bind_param("si", $token, $id);
    $upd->execute();
    $upd->close();
    echo json_encode(['success' => true, 'message' => 'Login successful', 'token' => $token, 'user_id' => $id, 'username' => $uname]);
} else {
    $stmt->close();
    echo json_encode(['success' => false, 'message' => 'Invalid username or password']);
}
$conn->close();
