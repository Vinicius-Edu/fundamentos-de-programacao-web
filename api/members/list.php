<?php
require_once __DIR__.'/../../auth/require_auth.php';
require_once __DIR__.'/../../config/db.php';

$stmt=$pdo->query('SELECT m.*, p.name AS plan_name FROM members m JOIN plans p ON p.id=m.plan_id');
echo json_encode(['members'=>$stmt->fetchAll()]);
