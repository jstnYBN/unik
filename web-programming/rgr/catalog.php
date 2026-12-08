<?php
require __DIR__ . '/bootstrap.php';
foreach (['q','hours','sort','page'] as $key) if (isset($_GET[$key]) && !is_string($_GET[$key])) abort_page(400, 'Неверный параметр ' . $key);
$q = trim($_GET['q'] ?? '');
if (mb_strlen($q, 'UTF-8') > 100) abort_page(400, 'Поисковый запрос слишком длинный.');
$hoursRaw = $_GET['hours'] ?? '';
if ($hoursRaw !== '' && ($hoursRaw !== trim($hoursRaw) || !ctype_digit($hoursRaw) || (int)$hoursRaw < 4 || (int)$hoursRaw > 200)) abort_page(400, 'Неверный фильтр по часам.');
$sort = $_GET['sort'] ?? 'new';
$orders = ['new'=>'created_at DESC, id DESC','old'=>'created_at ASC, id ASC','title'=>'title ASC, id ASC'];
if (!isset($orders[$sort])) abort_page(400, 'Неверный порядок сортировки.');
$pageRaw = $_GET['page'] ?? '1';
$page = valid_id($pageRaw);
if (!$page) abort_page(400, 'Неверный номер страницы.');
$where = [];
$params = [];
if ($q !== '') { $where[] = 'title LIKE :q'; $params[':q'] = '%' . addcslashes($q, '%_\\') . '%'; }
if ($hoursRaw !== '') { $where[] = 'hours = :hours'; $params[':hours'] = (int)$hoursRaw; }
$condition = $where ? ' WHERE ' . implode(' AND ', $where) : '';
$count = $pdo->prepare('SELECT COUNT(*) FROM courses' . $condition);
foreach ($params as $key=>$value) $count->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
$count->execute();
$total = (int)$count->fetchColumn();
$pages = max(1, (int)ceil($total / PAGE_SIZE));
$page = min($page, $pages);
$stmt = $pdo->prepare('SELECT id, title, content, created_at, hours FROM courses' . $condition . ' ORDER BY ' . $orders[$sort] . ' LIMIT :limit OFFSET :offset');
foreach ($params as $key=>$value) $stmt->bindValue($key, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
$stmt->bindValue(':limit', PAGE_SIZE, PDO::PARAM_INT);
$stmt->bindValue(':offset', ($page-1)*PAGE_SIZE, PDO::PARAM_INT);
$stmt->execute();
$rows = $stmt->fetchAll();
$link = fn(int $p): string => 'catalog.php?' . http_build_query(['q'=>$q,'hours'=>$hoursRaw,'sort'=>$sort,'page'=>$p]);
$title = 'Каталог';
require __DIR__ . '/header.php';
?>
<section class="hero compact"><span class="tag">12 стартовых программ</span><h1>Каталог интенсивов</h1><p>Найди тему, выбери объём и переходи к занятиям.</p></section>
<form class="filters" method="get" action="catalog.php"><label>Поиск по названию<input name="q" maxlength="100" value="<?= e($q) ?>" placeholder="Например, SQL"></label><label>Часов<input name="hours" type="number" min="4" max="200" value="<?= e($hoursRaw) ?>" placeholder="Например, 24"></label><label>Сортировка<select name="sort"><option value="new" <?= $sort==='new'?'selected':'' ?>>Сначала новые</option><option value="old" <?= $sort==='old'?'selected':'' ?>>Сначала старые</option><option value="title" <?= $sort==='title'?'selected':'' ?>>По названию</option></select></label><button>Применить</button><a href="catalog.php">Сбросить</a></form>
<div class="section-heading"><h2>Результаты</h2><span>Найдено: <?= $total ?> · На этой странице: <span id="visible-count"><?= count($rows) ?></span></span></div><button id="toggle-descriptions" type="button" class="secondary">Скрыть описания</button>
<?php if (!$rows): ?><p class="notice">Ничего не найдено.</p><?php else: ?><div class="grid" id="course-grid"><?php foreach ($rows as $row) card($row); ?></div><?php endif; ?>
<?php if ($total && $pages > 1): ?><nav class="pagination" aria-label="Страницы каталога"><?php for ($p=1;$p<=$pages;$p++): ?><a href="<?= e($link($p)) ?>" <?= $p===$page?'aria-current="page"':'' ?>><?= $p ?></a><?php endfor; ?></nav><?php endif; ?>
<script src="catalog.js" defer></script>
<?php require __DIR__ . '/footer.php'; ?>
