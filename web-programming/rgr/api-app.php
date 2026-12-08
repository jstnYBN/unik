<?php
require __DIR__ . '/bootstrap.php';
$title='Курсы через API'; require __DIR__ . '/header.php';
?>
<section class="hero compact"><span class="tag">Fetch + JSON</span><h1>Интенсивы без перезагрузки</h1><p>Данные приходят из API. Добавление и удаление доступны администратору.</p></section>
<p id="api-status" role="status" aria-live="polite">Загрузка интенсивов…</p>
<section id="api-admin" hidden><h2>Добавить интенсив</h2><form id="api-form" class="form"><label>Название<input name="title" minlength="3" maxlength="120" required></label><label>Описание<textarea name="content" minlength="20" maxlength="3000" required></textarea></label><label>Объём, часов<input name="hours" type="number" min="4" max="200" required></label><button>Добавить через API</button></form></section>
<h2>Список курсов</h2><div id="api-list" class="grid"></div><script src="api-app.js" defer></script>
<?php require __DIR__ . '/footer.php'; ?>
