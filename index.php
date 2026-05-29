<?php
$title = 'EduStart — обучение без лишних сложностей';
include 'includes/header.php';
?>

<section class="hero">
    <div>
        <p class="tag">Онлайн и очные курсы</p>
        <h1>EduStart помогает выбрать курс и быстро отправить заявку на обучение</h1>
        <p>
            Придуманная тема сайта: портал образовательного центра, где пользователи
            выбирают курсы, оформляют заявки и оставляют отзывы.
        </p>

        <div class="actions">
            <a class="btn" href="register.php">Начать обучение</a>
            <a class="btn ghost" href="login.php">Войти</a>
        </div>
    </div>

    <img src="assets/img/hero.svg" alt="Студент за ноутбуком">
</section>

<section class="slider" aria-label="Популярные направления обучения">
    <button class="slide-btn" data-dir="prev" aria-label="Предыдущее изображение">‹</button>

    <div class="slides">
        <article class="slide active">
            <img src="assets/img/slide-web.svg" alt="Иллюстрация курса веб-разработки">
        </article>

        <article class="slide">
            <img src="assets/img/slide-design.svg" alt="Иллюстрация курса дизайна интерфейсов">
        </article>

        <article class="slide">
            <img src="assets/img/slide-database.svg" alt="Иллюстрация курса баз данных">
        </article>
    </div>

    <button class="slide-btn" data-dir="next" aria-label="Следующее изображение">›</button>
</section>

<section class="cards">
    <article>
        <h3>Быстрая заявка</h3>
        <p>Укажите курс, дату старта и способ оплаты.</p>
    </article>

    <article>
        <h3>Личный кабинет</h3>
        <p>Следите за статусами своих заявок и оставляйте отзывы.</p>
    </article>

    <article>
        <h3>Администрирование</h3>
        <p>Администратор видит все заявки и меняет их статус.</p>
    </article>
</section>

<?php include 'includes/footer.php'; ?>
