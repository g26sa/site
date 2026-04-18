<?php
$servername = "localhost"; $username = "root"; $password = "mysql"; $dbname = "site";
$conn = new mysqli($servername, $username, $password, $dbname);
$message = $message_type = "";

if ($conn->connect_error) die("Ошибка: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (empty($name) || empty($email) || empty($_POST['password'])) {
        $message = "Заполните все поля!";
        $message_type = "error";
    } else {
        $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $message = "Email уже зарегистрирован!";
            $message_type = "error";
        } else {
            $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $name, $email, $pass);
            if ($stmt->execute()) {
                $message = "Регистрация успешна! Теперь можно войти.";
                $message_type = "success";
            } else {
                $message = "Ошибка: " . $stmt->error;
                $message_type = "error";
            }
            $stmt->close();
        }
        $check->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Регистрация пользователя</h1>
        <nav class="menu">
            <a href="index.php">Главная</a>
            <a href="login.php">Вход</a>
        </nav>
    </header>

    <div class="container">
        <div class="block">
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="post" class="form">
                <label>Имя: <input type="text" name="name" required></label>
                <label>Email: <input type="email" name="email" required></label>
                <label>Пароль: <input type="password" name="password" required minlength="6"></label>
                <button type="submit">Зарегистрироваться</button>
            </form>

            <p style="text-align: center; margin-top: 25px; color: black; font-size: 1.1em;">
                Уже есть аккаунт? <a href="login.php" style="color: blue;">Войти</a>
            </p>
        </div>
    </div>

    <footer class="footer">© 2026 Сайт с БД</footer>
</body>
</html>