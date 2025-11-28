<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../config/db.php';
session_start();

$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;
if (empty($data['username']) || empty($data['password'])) {
    http_response_code(400);
    echo json_encode(['error' => 'username and password required']);
    exit;
}

$stmt = $pdo->prepare('SELECT id, username, password_hash, name, role FROM users WHERE username=? LIMIT 1');
$stmt->execute([$data['username']]);
$user = $stmt->fetch();

if (!$user || !password_verify($data['password'], $user['password_hash'])) {
    http_response_code(401);
    echo json_encode(['error' => 'invalid credentials']);
    exit;
}

session_regenerate_id(true);
$_SESSION['user'] = $user;
echo json_encode(['success' => true, 'user' => $user]);
