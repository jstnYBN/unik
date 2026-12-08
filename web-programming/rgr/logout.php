<?php
require __DIR__ . '/bootstrap.php';
if ($_SERVER['REQUEST_METHOD']!=='POST') abort_page(405,'Выход выполняется через форму.');
csrf_check();
$_SESSION=[];
session_regenerate_id(true);
redirect('login.php');
