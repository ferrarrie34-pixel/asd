<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$title = 'Авторизация';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';

    if ($login === 'admin' && $pass === 'admin123') {
        $_SESSION['is_admin'] = true;
        redirect('admin.php');
    }

    $stmt = $pdo->prepare('SELECT * FROM users WHERE login = ?');
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        redirect('dashboard.php');
    }

    $error = 'Некорректный логин или пароль.';
}

include 'includes/header.php';
?>

<section class="form-box">
    <h1>Авторизация</h1>

    <?php if (!empty($_SESSION['success'])): ?>
        <p class="alert ok"><?= e($_SESSION['success']) ?></p>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>

    <?php if ($error): ?>
        <p class="alert error"><?= e($error) ?></p>
    <?php endif; ?>

    <form method="post" class="form">
        <label>
            Логин
            <input name="login" required>
        </label>

        <label>
            Пароль
            <input type="password" name="password" required>
        </label>

        <button class="btn" type="submit">Войти</button>
        <a href="register.php">Еще не зарегистрированы? Регистрация</a>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
