<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';

$title = 'Регистрация';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim($_POST['login'] ?? '');
    $pass = $_POST['password'] ?? '';
    $full = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if (!preg_match('/^[A-Za-z0-9]{6,}$/', $login)) {
        $errors[] = 'Логин: латиница и цифры, минимум 6 символов.';
    }

    if (strlen($pass) < 8) {
        $errors[] = 'Пароль должен быть минимум 8 символов.';
    }

    if (!preg_match('/^[А-Яа-яЁё ]+$/u', $full)) {
        $errors[] = 'ФИО: только кириллица и пробелы.';
    }

    if (!preg_match('/^8\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $phone)) {
        $errors[] = 'Телефон должен быть в формате 8(XXX)XXX-XX-XX.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Введите корректный адрес электронной почты.';
    }

    $stmt = $pdo->prepare('SELECT id FROM users WHERE login = ?');
    $stmt->execute([$login]);

    if ($stmt->fetch()) {
        $errors[] = 'Такой логин уже занят.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO users(login, password_hash, full_name, phone, email) VALUES (?, ?, ?, ?, ?)'
        );

        $stmt->execute([
            $login,
            password_hash($pass, PASSWORD_DEFAULT),
            $full,
            $phone,
            $email,
        ]);

        $_SESSION['success'] = 'Пользователь создан. Теперь войдите в систему.';
        redirect('login.php');
    }
}

include 'includes/header.php';
?>

<section class="form-box">
    <h1>Регистрация</h1>

    <?php foreach ($errors as $err): ?>
        <p class="alert error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form method="post" class="form" id="registerForm" novalidate>
        <label>
            Логин
            <input
                name="login"
                pattern="[A-Za-z0-9]{6,}"
                required
                value="<?= e($_POST['login'] ?? '') ?>"
            >
        </label>

        <label>
            Пароль
            <input type="password" name="password" minlength="8" required>
        </label>

        <label>
            ФИО
            <input
                name="full_name"
                pattern="[А-Яа-яЁё ]+"
                required
                value="<?= e($_POST['full_name'] ?? '') ?>"
            >
        </label>

        <label>
            Телефон
            <input
                name="phone"
                placeholder="8(999)123-45-67"
                pattern="8\(\d{3}\)\d{3}-\d{2}-\d{2}"
                required
                value="<?= e($_POST['phone'] ?? '') ?>"
            >
        </label>

        <label>
            Email
            <input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>">
        </label>

        <button class="btn" type="submit">Создать пользователя</button>
        <a href="login.php">Уже зарегистрированы? Авторизация</a>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
