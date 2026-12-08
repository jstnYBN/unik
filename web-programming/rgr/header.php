<?php $user = current_user(); $active = basename($_SERVER['SCRIPT_NAME'] ?? ''); ?>
<!doctype html>
<html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e(($title ?? SITE_NAME) . ' — ' . SITE_NAME) ?></title><link rel="stylesheet" href="main.css"></head>
<body><a class="skip" href="#main">К содержанию</a><header><a class="brand" href="index.php"><?= e(SITE_NAME) ?></a><nav aria-label="Основная навигация">
<?php foreach (['index.php'=>'Главная','catalog.php'=>'Каталог','contacts.php'=>'Контакты','saved.php'=>'Избранное','api-app.php'=>'API'] as $href=>$label): ?><a href="<?= $href ?>" <?= $active === $href ? 'aria-current="page"' : '' ?>><?= e($label) ?></a><?php endforeach; ?>
<?php if ($user): ?><a href="profile.php">Профиль</a><?php if ($user['role'] === 'admin'): ?><a href="admin.php">Управление</a><?php endif; ?><?php else: ?><a href="login.php">Вход</a><a href="register.php">Регистрация</a><?php endif; ?>
</nav></header><main id="main" class="guide">
