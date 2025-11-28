<?php
require_once __DIR__.'/../../auth/require_auth.php';
require_once __DIR__.'/../../config/db.php';

$stmt = $pdo->query('SELECT * FROM plans');
echo json_encode(['plans' => $stmt->fetchAll()]);
