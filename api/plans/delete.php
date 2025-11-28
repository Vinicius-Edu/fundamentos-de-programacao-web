<?php
require_once __DIR__.'/../../auth/require_auth.php';
require_once __DIR__.'/../../config/db.php';

$data=json_decode(file_get_contents('php://input'),true)??$_POST;

$stmt=$pdo->prepare('DELETE FROM plans WHERE id=?');
$stmt->execute([$data['id']]);

echo json_encode(['success'=>true]);
