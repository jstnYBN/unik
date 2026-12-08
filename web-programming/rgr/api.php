<?php
require __DIR__ . '/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); echo json_encode(['ok'=>false,'error'=>'Метод не поддерживается'], JSON_UNESCAPED_UNICODE); exit; }
$rows = $pdo->query('SELECT id, title, content, created_at, hours FROM courses ORDER BY created_at DESC, id DESC')->fetchAll();
echo json_encode(['ok'=>true,'items'=>$rows,'total'=>count($rows)], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
