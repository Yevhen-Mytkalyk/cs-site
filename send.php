<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$servername = "172.17.0.2";
$username = "root";
$password = "Yevhen123!";
$database = "cybersport";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("<h2 style='color:red;'>Помилка підключення до бази:</h2> " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? '');
    $email = trim($_POST["email"] ?? '');
    $password_plain = trim($_POST["password"] ?? '');

    if (empty($name) || empty($email) || empty($password_plain)) {
        die("<h2 style='color:orange;'>Помилка: Всі поля мають бути заповнені!</h2>
             <p>Перевір, чи у файлі form.php інпут пароля має саме <b>name='password'</b></p>
             <a href='form.php'>Повернутися назад</a>");
    }

    $hashed_password = password_hash($password_plain, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (name, email, pass) VALUES (?, ?, ?)");

    if (!$stmt) {
        die("<h2 style='color:red;'>Помилка підготовки запиту:</h2> " . $conn->error);
    }

    $stmt->bind_param("sss", $name, $email, $hashed_password);

    if ($stmt->execute()) {
        echo "<div style='background: #0b0f1a; color: #00f0ff; padding: 30px; border: 2px solid #00f0ff; border-radius: 15px; font-family: sans-serif; text-align: center; max-width: 500px; margin: 50px auto; box-shadow: 0 0 20px rgba(0,240,255,0.3);'>";
        echo "<h1 style='text-transform: uppercase;'>Реєстрація успішна!</h1>";
        echo "<hr style='border: 0; height: 1px; background: linear-gradient(90deg, transparent, #00f0ff, transparent); margin: 20px 0;'>";
        echo "<p>Вітаємо в команді, <b style='color:white;'>" . htmlspecialchars($name) . "</b>!</p>";
        echo "<p>Твій Email: <span style='color:white;'>" . htmlspecialchars($email) . "</span></p>";
        echo "<br>";
        echo "<a href='./login.php' style='display: inline-block; padding: 10px 25px; background: #00f0ff; color: #000; text-decoration: none; border-radius: 5px; font-weight: bold; transition: 0.3s;'>УВІЙТИ В АКАУНТ</a>";
        echo "</div>";
    } else {
        if ($conn->errno == 1062) {
            echo "<h2 style='color:orange; text-align:center;'>Користувач з таким Email вже існує!</h2>";
        } else {
            echo "<h2 style='color:red; text-align:center;'>Помилка при запису:</h2> " . $stmt->error;
        }
    }

    $stmt->close();
}

$conn->close();
?>