<?php
declare(strict_types=1);

ini_set('display_errors', '0');
session_start();
require_once __DIR__ . '/config.php';

const SITE_NAME = 'Интенсивы';
const PAGE_SIZE = 4;

function e(mixed $value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function input(array $source, string $key): ?string {
    return isset($source[$key]) && is_string($source[$key]) ? $source[$key] : null;
}
function valid_id(mixed $value): ?int {
    if (!is_string($value) && !is_int($value)) return null;
    $result = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
    return $result === false ? null : $result;
}
function abort_page(int $status, string $message): void {
    http_response_code($status);
    $title = (string) $status;
    require __DIR__ . '/header.php';
    echo '<section class="notice"><h1>' . $status . '</h1><p>' . e($message) . '</p><a href="index.php">На главную</a></section>';
    require __DIR__ . '/footer.php';
    exit;
}
function csrf(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void {
    $token = input($_POST, 'csrf');
    if ($token === null || !hash_equals(csrf(), $token)) abort_page(403, 'Неверный CSRF-токен.');
}
function redirect(string $url): void {
    header('Location: ' . $url, true, 303);
    exit;
}
function current_user(): ?array {
    global $pdo;
    if (empty($_SESSION['user_id'])) return null;
    $stmt = $pdo->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    if (!$user) unset($_SESSION['user_id']);
    return $user ?: null;
}
function require_user(): array {
    $user = current_user();
    if (!$user) { header('Location: login.php', true, 302); exit; }
    return $user;
}
function require_admin(): array {
    $user = require_user();
    if ($user['role'] !== 'admin') abort_page(403, 'Управление доступно только администратору.');
    return $user;
}
function course(int $id): ?array {
    global $pdo;
    $stmt = $pdo->prepare('SELECT id, title, content, created_at, hours FROM courses WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}
function course_errors(array $data): array {
    $errors = [];
    foreach (['title', 'content', 'hours'] as $key) {
        if (!isset($data[$key]) || !is_string($data[$key])) $errors[$key] = 'Введите корректное значение.';
    }
    if (isset($errors['title'], $errors['content'], $errors['hours'])) return $errors;
    if (!isset($errors['title'])) {
        $len = mb_strlen(trim($data['title']), 'UTF-8');
        if ($len < 3 || $len > 120) $errors['title'] = 'Название: от 3 до 120 символов.';
    }
    if (!isset($errors['content'])) {
        $len = mb_strlen(trim($data['content']), 'UTF-8');
        if ($len < 20 || $len > 3000) $errors['content'] = 'Описание: от 20 до 3000 символов.';
    }
    if (!isset($errors['hours']) && ($data['hours'] === '' || !ctype_digit($data['hours']) || (int)$data['hours'] < 4 || (int)$data['hours'] > 200)) {
        $errors['hours'] = 'Объём: целое число от 4 до 200 часов.';
    }
    return $errors;
}
function course_stats(array $rows): array {
    $count = count($rows);
    $length = 0;
    $hours = 0;
    foreach ($rows as $row) { $length += mb_strlen($row['title'], 'UTF-8'); $hours += (int)$row['hours']; }
    return ['count' => $count, 'average' => $count ? round($length / $count, 1) : 0, 'hours' => $hours, 'days' => (int) ceil($hours / 4)];
}
function card(array $row): void {
    $id = (int)$row['id'];
    echo '<article class="card" data-course-card><span class="tag">' . e($row['hours']) . ' часов</span><h2><a href="detail.php?id=' . $id . '">' . e($row['title']) . '</a></h2>';
    echo '<p class="meta">' . e(date('d.m.Y', strtotime($row['created_at']))) . '</p>';
    echo '<p data-description>' . e(mb_strimwidth($row['content'], 0, 170, '…', 'UTF-8')) . '</p>';
    echo '<div class="actions"><a href="detail.php?id=' . $id . '">Подробнее</a>';
    echo '<form method="post" action="saved.php"><input type="hidden" name="csrf" value="' . e(csrf()) . '"><input type="hidden" name="id" value="' . $id . '"><input type="hidden" name="action" value="add"><button type="submit">В избранное</button></form></div></article>';
}
