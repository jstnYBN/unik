<?php
require __DIR__ . '/bootstrap.php';
$all = $pdo->query('SELECT id, title, content, created_at, hours FROM courses ORDER BY created_at DESC, id DESC')->fetchAll();
$stats = course_stats($all);
$title = 'Главная';
require __DIR__ . '/header.php';
?>
<section class="hero"><span class="tag">Учись в своём темпе</span><h1>Навыки, которые сразу идут в дело</h1><p>Практические интенсивы от первого шага до результата. Выбирай направление и планируй нагрузку.</p><a class="button" href="catalog.php">Смотреть каталог</a></section>
<section class="metrics" aria-label="Статистика"><div><strong><?= $stats['count'] ?></strong><span>интенсивов</span></div><div><strong><?= e($stats['average']) ?></strong><span>средняя длина названия</span></div><div><strong><?= $stats['hours'] ?></strong><span>часов в программе</span></div><div><strong><?= $stats['days'] ?></strong><span>учебных дней по 4 часа</span></div></section>
<div class="section-heading"><h2>Последние интенсивы</h2><a href="catalog.php">Весь каталог →</a></div><div class="grid"><?php foreach (array_slice($all, 0, 3) as $row) card($row); ?></div>
<section class="hero compact"><h2>Как рассчитывается план?</h2><p>Складываем часы всех курсов и делим на четыре часа занятий в день. Результат округляем вверх: неполный день тоже нужен для завершения программы.</p></section>
<?php require __DIR__ . '/footer.php'; ?>
