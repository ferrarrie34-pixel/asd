<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';

require_auth();

if (is_admin()) {
    redirect('admin.php');
}

$title = 'Мои заявки';
$review_msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rating = (int) ($_POST['rating'] ?? 0);
    $text = trim($_POST['text'] ?? '');

    if ($rating >= 1 && $rating <= 5 && $text !== '') {
        $stmt = $pdo->prepare('INSERT INTO reviews(user_id, rating, text) VALUES (?, ?, ?)');
        $stmt->execute([$_SESSION['user_id'], $rating, $text]);

        $review_msg = 'Спасибо! Отзыв сохранен.';
    } else {
        $review_msg = 'Заполните отзыв и выберите оценку от 1 до 5.';
    }
}

$stmt = $pdo->prepare('SELECT * FROM applications WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_id']]);
$apps = $stmt->fetchAll();

include 'includes/header.php';
?>

<section class="page-head">
    <h1>Мои заявки</h1>
    <a class="btn" href="create_request.php">Сформировать заявку</a>
</section>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Курс</th>
                <th>Дата начала</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Комментарий</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!$apps): ?>
                <tr>
                    <td colspan="5">У вас пока нет заявок.</td>
                </tr>
            <?php endif; ?>

            <?php foreach ($apps as $app): ?>
                <tr>
                    <td><?= e($app['course_name']) ?></td>
                    <td><?= e($app['start_date']) ?></td>
                    <td><?= payment_label($app['payment_method']) ?></td>
                    <td>
                        <span class="status <?= e($app['status']) ?>">
                            <?= status_label($app['status']) ?>
                        </span>
                    </td>
                    <td><?= e($app['admin_comment'] ?? '') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<section class="form-box narrow">
    <h2>Оставить отзыв о качестве образовательных услуг</h2>

    <?php if ($review_msg): ?>
        <p class="alert ok"><?= e($review_msg) ?></p>
    <?php endif; ?>

    <form method="post" class="form">
        <label>
            Оценка
            <select name="rating" required>
                <option value="">Выберите</option>
                <option>5</option>
                <option>4</option>
                <option>3</option>
                <option>2</option>
                <option>1</option>
            </select>
        </label>

        <label>
            Отзыв
            <textarea name="text" required></textarea>
        </label>

        <button class="btn">Отправить отзыв</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
