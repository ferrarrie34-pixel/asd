<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';

require_auth();

if (is_admin()) {
    redirect('admin.php');
}

$title = 'Формирование заявки';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $course = trim($_POST['course_name'] ?? '');
    $date = trim($_POST['start_date'] ?? '');
    $payment = $_POST['payment_method'] ?? '';

    if ($course === '') {
        $errors[] = 'Введите наименование курса.';
    }

    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        $errors[] = 'Введите дату начала обучения.';
    }

    if (!in_array($payment, ['cash', 'phone_transfer'], true)) {
        $errors[] = 'Выберите способ оплаты.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO applications(user_id, course_name, start_date, payment_method) VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([
            $_SESSION['user_id'],
            $course,
            $date,
            $payment,
        ]);

        $_SESSION['success'] = 'Заявка отправлена администратору.';
        redirect('dashboard.php');
    }
}

include 'includes/header.php';
?>

<section class="form-box">
    <h1>Формирование заявки</h1>

    <?php foreach ($errors as $err): ?>
        <p class="alert error"><?= e($err) ?></p>
    <?php endforeach; ?>

    <form method="post" class="form">
        <label>
            Наименование курса
            <input
                name="course_name"
                required
                value="<?= e($_POST['course_name'] ?? '') ?>"
            >
        </label>

        <label>
            Желаемая дата начала обучения
            <input
                type="date"
                name="start_date"
                required
                value="<?= e($_POST['start_date'] ?? '') ?>"
            >
        </label>

        <fieldset>
            <legend>Способ оплаты</legend>

            <label class="radio">
                <input type="radio" name="payment_method" value="cash" required>
                Наличными
            </label>

            <label class="radio">
                <input type="radio" name="payment_method" value="phone_transfer">
                Переводом по номеру телефона
            </label>
        </fieldset>

        <button class="btn" type="submit">Отправить</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
