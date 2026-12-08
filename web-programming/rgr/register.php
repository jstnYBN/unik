<?php
require __DIR__ . '/bootstrap.php';
$errors=[]; $name=''; $email='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $name=trim(input($_POST,'name') ?? '');
    $email=strtolower(trim(input($_POST,'email') ?? ''));
    $password=input($_POST,'password') ?? '';
    $confirmation=input($_POST,'confirmation') ?? '';
    if (mb_strlen($name,'UTF-8')<1 || mb_strlen($name,'UTF-8')>80) $errors[]='Имя: от 1 до 80 символов.';
    if (strlen($email)>191 || !filter_var($email,FILTER_VALIDATE_EMAIL)) $errors[]='Укажите корректный email.';
    if (strlen($password)<12 || strlen($password)>72 || str_contains($password,"\0")) $errors[]='Пароль: от 12 до 72 байт без нулевого байта.';
    if ($password!==$confirmation) $errors[]='Пароли не совпадают.';
    if (!$errors) {
        try {
            $stmt=$pdo->prepare("INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,'user')");
            $stmt->execute([$name,$email,password_hash($password,PASSWORD_BCRYPT)]);
            redirect('login.php?registered=1');
        } catch (PDOException $ex) {
            if (($ex->errorInfo[0] ?? '')==='23000') $errors[]='Этот email уже зарегистрирован.';
            else throw $ex;
        }
    }
}
$title='Регистрация'; require __DIR__ . '/header.php';
?>
<section class="hero compact"><h1>Создать аккаунт</h1><p>Сохраняй понравившиеся интенсивы и возвращайся к ним.</p></section>
<?php foreach($errors as $error): ?><p role="alert" class="error"><?= e($error) ?></p><?php endforeach; ?>
<form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><label>Имя<input name="name" maxlength="80" value="<?= e($name) ?>" autocomplete="name" required></label><label>Email<input type="email" name="email" maxlength="191" value="<?= e($email) ?>" autocomplete="email" required></label><label>Пароль <small>12–72 байта</small><input type="password" name="password" minlength="12" autocomplete="new-password" required></label><label>Повтор пароля<input type="password" name="confirmation" autocomplete="new-password" required></label><button>Зарегистрироваться</button></form><p>Уже есть аккаунт? <a href="login.php">Войти</a></p>
<?php require __DIR__ . '/footer.php'; ?>
