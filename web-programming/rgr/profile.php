<?php
require __DIR__ . '/bootstrap.php';
$user=require_user();
$title='Профиль'; require __DIR__ . '/header.php';
?>
<section class="hero compact"><span class="tag"><?= $user['role']==='admin'?'Администратор':'Участник' ?></span><h1>Привет, <?= e($user['name']) ?>!</h1><p>Твоя учётная запись в проекте «<?= e(SITE_NAME) ?>».</p></section>
<div class="profile-card"><h2>Данные профиля</h2><p><strong>Имя:</strong> <?= e($user['name']) ?></p><p><strong>Email:</strong> <?= e($user['email']) ?></p><p><strong>Роль:</strong> <?= e($user['role']) ?></p><div class="actions"><a class="button" href="saved.php">Моё избранное</a><?php if ($user['role']==='admin'): ?><a class="button secondary" href="admin.php">Управление курсами</a><?php endif; ?></div></div>
<form method="post" action="logout.php"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><button class="danger">Выйти</button></form>
<?php require __DIR__ . '/footer.php'; ?>
