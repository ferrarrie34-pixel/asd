<?php
require_once __DIR__ . '/helpers.php';
?>
<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title ?? 'EduStart') ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <a class="logo" href="index.php">EduStart</a>

    <button class="burger" id="burger" aria-label="Открыть меню">☰</button>

    <nav class="nav" id="nav">
        <a href="index.php">Главная</a>

        <?php if (is_admin()): ?>
            <a href="admin.php">Админ-панель</a>
            <a href="logout.php">Выход</a>
        <?php elseif (is_auth()): ?>
            <a href="dashboard.php">Мои заявки</a>
            <a href="create_request.php">Новая заявка</a>
            <a href="logout.php">Выход</a>
        <?php else: ?>
            <a href="login.php">Вход</a>
            <a class="btn small" href="register.php">Регистрация</a>
        <?php endif; ?>
    </nav>
</header>

<main>
