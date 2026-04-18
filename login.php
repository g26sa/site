<?php
session_start();
$servername = "localhost"; $username = "root"; $password = "mysql"; $dbname = "site";
$conn = new mysqli($servername, $username, $password, $dbname);
$message = $message_type = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($pass, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $stmt->close();
        $conn->close();
        header("Location: index.php");
        exit();
    } else {
        $message = "Неверный email или пароль!";
        $message_type = "error";
    }
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="header">
        <h1>Вход в систему</h1>
        <nav class="menu">
            <a href="index.php">Главная</a>
            <a href="register.php">Регистрация</a>
        </nav>
    </header>

    <div class="container">
        <div class="block">
            <?php if ($message): ?>
                <div class="message <?php echo $message_type; ?>"><?php echo $message; ?></div>
            <?php endif; ?>

            <form method="post" class="form">
                <label>Email: <input type="email" name="email" required></label>
                <label>Пароль: <input type="password" name="password" required></label>
                <button type="submit">Войти</button>
            </form>
        </div>
    </div>

    <footer class="footer">© 2026</footer>
</body>
</html>