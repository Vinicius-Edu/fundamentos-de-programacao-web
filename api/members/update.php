<?php
require_once __DIR__.'/../../auth/require_auth.php';
require_once __DIR__.'/../../config/db.php';

$data=json_decode(file_get_contents('php://input'),true)??$_POST;

$stmt=$pdo->prepare('UPDATE members SET plan_id=?, full_name=?, email=?, phone=?, joined_date=?, notes=? WHERE id=?');
$stmt->execute([$data['plan_id'],$data['full_name'],$data['email'],$data['phone'],$data['joined_date'],$data['notes'],$data['id']]);

echo json_encode(['success'=>true]);
