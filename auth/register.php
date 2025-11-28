<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

if (empty($data['username']) || empty($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'username and password required']);
    exit;
}

$username = trim($data['username']);
$password = $data['password'];
$name = $data['name'] ?? null;
$role = $data['role'] ?? 'operator';

if (!preg_match('/^[a-zA-Z0-9_\.@-]{3,80}$/', $username)) {
    http_response_code(400);
    echo json_encode(['error' => 'invalid username format']);
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, name, role) VALUES (?, ?, ?, ?)');
    $stmt->execute([$username, $hash, $name, $role]);
    echo json_encode(['success' => true]);
} catch (PDOException $e) {
    http_response_code(409);
    echo json_encode(['error' => 'username already exists']);
}
