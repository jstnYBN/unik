<?php
require __DIR__ . '/bootstrap.php';
if (current_user()) redirect('profile.php');
$error=''; $email='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrf_check();
    $email=strtolower(trim(input($_POST,'email') ?? ''));
    $password=input($_POST,'password') ?? '';
    $stmt=$pdo->prepare('SELECT id,password_hash FROM users WHERE email=?');
    $stmt->execute([$email]);
    $row=$stmt->fetch();
    if ($row && password_verify($password,$row['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user_id']=(int)$row['id'];
        redirect('profile.php');
    }
    $error='Неверный email или пароль.';
}
$title='Вход'; require __DIR__ . '/header.php';
?>
<section class="hero compact"><h1>Войти</h1><p>Продолжи там, где остановился.</p></section>
<?php if (isset($_GET['registered'])): ?><p class="success">Регистрация завершена. Теперь войди.</p><?php endif; ?>
<?php if ($error): ?><p class="error" role="alert"><?= e($error) ?></p><?php endif; ?>
<form class="form" method="post"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><label>Email<input type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required></label><label>Пароль<input type="password" name="password" autocomplete="current-password" required></label><button>Войти</button></form><p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
<?php require __DIR__ . '/footer.php'; ?>
