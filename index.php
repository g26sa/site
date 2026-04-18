<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Шаблон сайта</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Название предметной области</h1>
        <nav class="menu">
            <a href="#home">Главная</a>
            <a href="#topic">Предметная область</a>
            <?php if (isset($_SESSION['user_name'])): ?>
                <a href="logout.php">Выход</a>
            <?php else: ?>
                <a href="register.php">Регистрация</a>
                <a href="login.php">Вход</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="container">
        <section id="home" class="block">
            <h2>Главная</h2>
            <?php if (isset($_SESSION['user_name'])): ?>
                <div class="message success">
                    Добро пожаловать обратно, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?>!</strong>
                </div>
            <?php endif; ?>
            
            <p>Это <b>универсальный шаблон сайта</b> для разных предметных областей. Подходит для курсовых проектов по веб-разработке.</p>

            <h3>Маркированный список</h3>
            <ul>
                <li>Простая адаптация под любую тему</li>
                <li>Работает с БД MySQL</li>
                <li>Готовый дизайн CSS</li>
                <li>Регистрация и авторизация</li>
            </ul>

            <h3>Нумерованный список</h3>
            <ol>
                <li>Создай БД в phpMyAdmin</li>
                <li>Скопируй файлы в www/</li>
                <li>Запусти AMMPPS</li>
                <li>Готово!</li>
            </ol>
        </section>

        <section id="topic" class="block">
            <h2>Предметная область</h2>
            <p>Здесь описание твоей темы. Например, <i>информационные системы</i>, программирование, база данных или любая другая область.</p>

            <div class="images">
                <img src="https://picsum.photos/300/200?1" alt="Пример 1">
                <img src="https://picsum.photos/300/200?2" alt="Пример 2">
                <img src="https://picsum.photos/300/200?3" alt="Пример 3">
                <img src="https://picsum.photos/300/200?4" alt="Пример 4">
                <img src="https://picsum.photos/300/200?5" alt="Пример 5">
            </div>

            <h3>Таблица характеристик</h3>
            <table>
                <tr><th>Параметр</th><th>Значение</th></tr>
                <tr><td>Тема</td><td>Информационные системы</td></tr>
                <tr><td>БД</td><td>MySQL</td></tr>
                <tr><td>Регистрация</td><td>Работает</td></tr>
                <tr><td>Дизайн</td><td>CSS Flexbox</td></tr>
            </table>

            <p>Полезная ссылка: <a href="https://www.w3schools.com/" target="_blank">W3Schools</a></p>
        </section>
    </main>

    <footer class="footer">
        <p>© 2026 Шаблон для курсовой работы | БГТУ</p>
    </footer>
</body>
</html>