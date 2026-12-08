<?php
declare(strict_types=1);

// Впишите параметры MySQL из OSPanel в локальный config.local.php (не публикуйте его).
$db = is_file(__DIR__ . '/config.local.php')
    ? require __DIR__ . '/config.local.php'
    : require __DIR__ . '/config.example.php';
$pdo = new PDO($db['dsn'], $db['user'], $db['password'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
]);
