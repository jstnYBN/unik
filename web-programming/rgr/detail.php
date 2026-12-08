<?php
require __DIR__ . '/bootstrap.php';
$id = valid_id($_GET['id'] ?? null);
if (!$id) abort_page(400, 'Укажите целочисленный id записи.');
$row = course($id);
if (!$row) abort_page(404, 'Интенсив не найден.');
$title = $row['title'];
require __DIR__ . '/header.php';
?>
<a href="catalog.php">← К каталогу</a><article class="prose detail"><span class="tag"><?= e($row['hours']) ?> часов</span><h1><?= e($row['title']) ?></h1><p class="meta">Добавлен <?= e(date('d.m.Y', strtotime($row['created_at']))) ?></p><p><?= nl2br(e($row['content'])) ?></p><p>В учебном плане: <?= (int)ceil((int)$row['hours']/4) ?> дней по 4 часа.</p><form method="post" action="saved.php"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="add"><input type="hidden" name="id" value="<?= $id ?>"><button>Добавить в избранное</button></form></article>
<?php require __DIR__ . '/footer.php'; ?>
