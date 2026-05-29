<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';

if (!is_admin()) {
    redirect('login.php');
}

$title = 'Панель администратора';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['id'] ?? 0);
    $status = $_POST['status'] ?? 'new';
    $comment = trim($_POST['admin_comment'] ?? '');

    if (in_array($status, ['new', 'approved', 'rejected'], true)) {
        $stmt = $pdo->prepare('UPDATE applications SET status = ?, admin_comment = ? WHERE id = ?');
        $stmt->execute([$status, $comment, $id]);
    }
}

$apps = $pdo->query(
    'SELECT a.*, u.full_name, u.phone, u.email
     FROM applications a
     JOIN users u ON u.id = a.user_id
     ORDER BY a.created_at DESC'
)->fetchAll();

$reviews = $pdo->query(
    'SELECT r.*, u.full_name
     FROM reviews r
     JOIN users u ON u.id = r.user_id
     ORDER BY r.created_at DESC'
)->fetchAll();

include 'includes/header.php';
?>

<section class="page-head">
    <h1>Панель администратора</h1>
    <p>Вход: admin / admin123</p>
</section>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Пользователь</th>
                <th>Контакты</th>
                <th>Курс</th>
                <th>Дата</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Действие</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($apps as $app): ?>
                <tr>
                    <td><?= e($app['full_name']) ?></td>
                    <td>
                        <?= e($app['phone']) ?><br>
                        <?= e($app['email']) ?>
                    </td>
                    <td><?= e($app['course_name']) ?></td>
                    <td><?= e($app['start_date']) ?></td>
                    <td><?= payment_label($app['payment_method']) ?></td>
                    <td><?= status_label($app['status']) ?></td>
                    <td>
                        <form method="post" class="inline-form">
                            <input type="hidden" name="id" value="<?= (int) $app['id'] ?>">

                            <select name="status">
                                <option value="new">На рассмотрении</option>
                                <option value="approved" <?= $app['status'] === 'approved' ? 'selected' : '' ?>>
                                    Одобрена
                                </option>
                                <option value="rejected" <?= $app['status'] === 'rejected' ? 'selected' : '' ?>>
                                    Отклонена
                                </option>
                            </select>

                            <input
                                name="admin_comment"
                                placeholder="Комментарий"
                                value="<?= e($app['admin_comment'] ?? '') ?>"
                            >

                            <button class="btn small">Сохранить</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<section>
    <h2>Отзывы</h2>

    <div class="review-list">
        <?php foreach ($reviews as $r): ?>
            <article>
                <b><?= e($r['full_name']) ?> — <?= (int) $r['rating'] ?>/5</b>
                <p><?= e($r['text']) ?></p>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
