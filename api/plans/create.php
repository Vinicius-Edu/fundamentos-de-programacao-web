<?php
require_once __DIR__.'/../../auth/require_auth.php';
require_once __DIR__.'/../../config/db.php';

$data=json_decode(file_get_contents('php://input'),true)??$_POST;

$stmt=$pdo->prepare('INSERT INTO plans(name,price,duration_months) VALUES(?,?,?)');
$stmt->execute([$data['name'],$data['price'],$data['duration_months']]);

echo json_encode(['success'=>true,'id'=>$pdo->lastInsertId()]);
