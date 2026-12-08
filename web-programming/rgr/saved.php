<?php
require __DIR__ . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = valid_id($_POST['id'] ?? null);
    $action = input($_POST,'action');
    if (!$id || !in_array($action, ['add','remove'], true)) abort_page(400, 'Неверный запрос.');
    if ($action === 'add') {
        if (!course($id)) abort_page(404, 'Интенсив не найден.');
        $_SESSION['saved'][$id] = $id;
    } else unset($_SESSION['saved'][$id]);
    redirect('saved.php');
}
$ids = array_values(array_filter(array_map('intval', $_SESSION['saved'] ?? []), fn($id)=>$id>0));
$rows = [];
if ($ids) {
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare('SELECT id, title, content, created_at, hours FROM courses WHERE id IN (' . $placeholders . ') ORDER BY created_at DESC, id DESC');
    $stmt->execute($ids); $rows = $stmt->fetchAll();
}
$title = 'Избранное'; require __DIR__ . '/header.php';
?>
<section class="hero compact"><h1>Избранное</h1><p>Курсы, к которым хочется вернуться. Список хранится в текущем браузере.</p></section>
<?php if (!$rows): ?><p class="notice">Пока ничего не сохранено. <a href="catalog.php">Перейти в каталог</a></p><?php else: ?><div class="grid"><?php foreach ($rows as $row): ?><article class="card"><span class="tag"><?= (int)$row['hours'] ?> часов</span><h2><a href="detail.php?id=<?= (int)$row['id'] ?>"><?= e($row['title']) ?></a></h2><p><?= e(mb_strimwidth($row['content'],0,150,'…','UTF-8')) ?></p><form method="post" action="saved.php"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><input type="hidden" name="action" value="remove"><button class="secondary">Убрать</button></form></article><?php endforeach; ?></div><?php endif; ?>
<?php require __DIR__ . '/footer.php'; ?>
