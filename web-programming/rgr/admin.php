<?php
require __DIR__ . '/bootstrap.php';
require_admin();
$action = input($_POST, 'action') ?? 'create';
$errors = [];
$values = ['title'=>'','content'=>'','hours'=>''];
$editId = isset($_GET['id']) ? valid_id($_GET['id']) : null;
if (isset($_GET['id']) && !$editId) abort_page(400, 'Неверный id.');
$editing = $editId ? course($editId) : null;
if ($editId && !$editing) abort_page(404, 'Запись не найдена.');
if ($editing) $values = $editing;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (!in_array($action, ['create','update','delete'], true)) abort_page(400, 'Неизвестное действие.');
    if ($action === 'delete') {
        $id = valid_id($_POST['id'] ?? null);
        if (!$id) abort_page(400, 'Неверный id.');
        $stmt = $pdo->prepare('DELETE FROM courses WHERE id = ?');
        $stmt->execute([$id]);
        if (!$stmt->rowCount()) abort_page(404, 'Запись уже удалена или не существует.');
        redirect('admin.php?done=deleted');
    }
    foreach (['title','content','hours'] as $key) $values[$key] = input($_POST, $key) ?? '';
    $errors = course_errors($_POST);
    if ($action === 'update') {
        $id = valid_id($_POST['id'] ?? null);
        if (!$id) abort_page(400, 'Неверный id.');
        $editing = course($id);
        if (!$editing) abort_page(404, 'Запись не найдена.');
        $editId = $id;
    }
    if (!$errors) {
        $data = [trim($values['title']),trim($values['content']),(int)$values['hours']];
        if ($action === 'create') {
            $stmt = $pdo->prepare('INSERT INTO courses (title, content, hours) VALUES (?, ?, ?)');
            $stmt->execute($data);
            redirect('admin.php?done=created');
        }
        $stmt = $pdo->prepare('UPDATE courses SET title=?, content=?, hours=? WHERE id=?');
        $stmt->execute([...$data,$editId]);
        redirect('admin.php?done=updated');
    }
}
$rows = $pdo->query('SELECT id, title, created_at, hours FROM courses ORDER BY created_at DESC, id DESC')->fetchAll();
$title = 'Управление'; require __DIR__ . '/header.php';
?>
<section class="hero compact"><h1>Управление интенсивами</h1><p>Добавление, редактирование и удаление программ.</p></section>
<?php if (isset($_GET['done']) && in_array($_GET['done'], ['created','updated','deleted'], true)): ?><p class="success" role="status">Изменение сохранено.</p><?php endif; ?>
<h2><?= $editId ? 'Редактировать интенсив №' . $editId : 'Добавить интенсив' ?></h2>
<form class="form" method="post" action="admin.php<?= $editId ? '?id='.$editId : '' ?>" novalidate><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="<?= $editId?'update':'create' ?>"><?php if ($editId): ?><input type="hidden" name="id" value="<?= $editId ?>"><?php endif; ?>
<label>Название <small>3–120 символов</small><input name="title" maxlength="120" value="<?= e($values['title']) ?>" required></label><?php if (isset($errors['title'])): ?><p class="error" role="alert"><?= e($errors['title']) ?></p><?php endif; ?>
<label>Описание <small>20–3000 символов</small><textarea name="content" maxlength="3000" required><?= e($values['content']) ?></textarea></label><?php if (isset($errors['content'])): ?><p class="error" role="alert"><?= e($errors['content']) ?></p><?php endif; ?>
<label>Объём, часов <small>Целое число от 4 до 200</small><input name="hours" type="number" min="4" max="200" value="<?= e($values['hours']) ?>" required></label><?php if (isset($errors['hours'])): ?><p class="error" role="alert"><?= e($errors['hours']) ?></p><?php endif; ?>
<div class="actions"><button><?= $editId?'Сохранить изменения':'Добавить курс' ?></button><?php if ($editId): ?><a href="admin.php">Отменить</a><?php endif; ?></div></form>
<h2>Все интенсивы</h2><div class="table-wrap"><table><thead><tr><th>ID</th><th>Название</th><th>Часы</th><th>Действия</th></tr></thead><tbody><?php foreach ($rows as $row): ?><tr><td><?= (int)$row['id'] ?></td><td><?= e($row['title']) ?></td><td><?= (int)$row['hours'] ?></td><td><div class="actions"><a href="admin.php?id=<?= (int)$row['id'] ?>">Изменить</a><form method="post" action="admin.php" data-confirm="Удалить «<?= e($row['title']) ?>»?"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$row['id'] ?>"><button type="submit" class="danger">Удалить</button></form></div></td></tr><?php endforeach; ?></tbody></table></div>
<script src="admin.js" defer></script>
<?php require __DIR__ . '/footer.php'; ?>
