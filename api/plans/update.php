<?php
require_once __DIR__.'/../../auth/require_auth.php';
require_once __DIR__.'/../../config/db.php';

$data=json_decode(file_get_contents('php://input'),true)??$_POST;

$stmt=$pdo->prepare('UPDATE plans SET name=?,price=?,duration_months=? WHERE id=?');
$stmt->execute([$data['name'],$data['price'],$data['duration_months'],$data['id']]);

echo json_encode(['success'=>true]);
