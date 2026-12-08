<?php
require __DIR__ . '/bootstrap.php';
$contacts = $pdo->query('SELECT name, email, address, working_hours FROM contacts ORDER BY id')->fetchAll();
$title = 'Контакты'; require __DIR__ . '/header.php';
?>
<section class="hero compact"><h1>Контакты</h1><p>Поможем подобрать интенсив и разобраться с программой.</p></section><div class="grid"><?php foreach ($contacts as $person): ?><article class="card"><h2><?= e($person['name']) ?></h2><p><a href="mailto:<?= e($person['email']) ?>"><?= e($person['email']) ?></a></p><p><?= e($person['address']) ?></p><p class="meta"><?= e($person['working_hours']) ?></p></article><?php endforeach; ?></div>
<?php require __DIR__ . '/footer.php'; ?>
