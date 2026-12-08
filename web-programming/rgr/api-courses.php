<?php
require __DIR__ . '/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
function reply(int $status, array $data): void {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}
$method=$_SERVER['REQUEST_METHOD'];
if ($method==='GET') {
    $items=$pdo->query('SELECT id,title,content,created_at,hours FROM courses ORDER BY created_at DESC,id DESC')->fetchAll();
    $user=current_user();
    reply(200,['ok'=>true,'items'=>$items,'total'=>count($items),'can_edit'=>$user && $user['role']==='admin','csrf'=>$user && $user['role']==='admin' ? csrf() : null]);
}
if ($method!=='POST') reply(405,['ok'=>false,'error'=>'Метод не поддерживается']);
$user=current_user();
if (!$user) reply(401,['ok'=>false,'error'=>'Сначала войдите в аккаунт']);
if ($user['role']!=='admin') reply(403,['ok'=>false,'error'=>'Нужна роль администратора']);
$token=input($_POST,'csrf');
if ($token===null || !hash_equals(csrf(),$token)) reply(403,['ok'=>false,'error'=>'Неверный CSRF-токен']);
$action=input($_POST,'action');
if ($action==='create') {
    $errors=course_errors($_POST);
    if ($errors) reply(422,['ok'=>false,'error'=>'Проверьте поля формы','fields'=>$errors]);
    $stmt=$pdo->prepare('INSERT INTO courses (title,content,hours) VALUES (?,?,?)');
    $stmt->execute([trim($_POST['title']),trim($_POST['content']),(int)$_POST['hours']]);
    reply(201,['ok'=>true,'id'=>(int)$pdo->lastInsertId(),'message'=>'Интенсив добавлен']);
}
if ($action==='delete') {
    $id=valid_id($_POST['id'] ?? null);
    if (!$id) reply(400,['ok'=>false,'error'=>'Неверный id']);
    $stmt=$pdo->prepare('DELETE FROM courses WHERE id=?');
    $stmt->execute([$id]);
    if (!$stmt->rowCount()) reply(404,['ok'=>false,'error'=>'Интенсив уже удалён или не существует']);
    reply(200,['ok'=>true,'message'=>'Интенсив удалён']);
}
reply(400,['ok'=>false,'error'=>'Неизвестное действие']);
