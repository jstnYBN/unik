<?php
require_once __DIR__ . '/auth.php';

$user = auth_require_user();
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Помощь по аккаунту</title>
</head>
<body>
    <h1>Помощь по аккаунту</h1>
    <p>Здравствуйте, <?= auth_e($user['name']) ?>!</p>
    <p>Здесь размещена помощь для зарегистрированных пользователей.</p>
    <p><a href="profile.php">Вернуться в профиль</a></p>
</body>
</html>