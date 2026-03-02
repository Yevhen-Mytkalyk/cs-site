<?php
session_start();

$servername = "172.17.0.2";
$username = "root";
$password = "Yevhen123!";
$database = "cybersport";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Помилка підключення: " . $conn->connect_error);
}

$error_message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? '');
    $password_plain = trim($_POST["password"] ?? '');

    if (!empty($email) && !empty($password_plain)) {
        $stmt = $conn->prepare("SELECT id, name, pass FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows === 1) {
            $stmt->bind_result($id, $name, $hashed_password);
            $stmt->fetch();

            if (password_verify($password_plain, $hashed_password)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_name'] = $name;

                header("Location: index.php");
                exit();
            } else {
                $error_message = "Невірний пароль!";
            }
        } else {
            $error_message = "Користувач не знайдений!";
        }
        $stmt->close();
    } else {
        $error_message = "Будь ласка, заповніть всі поля.";
    }
}
$conn->close();

require_once './header.php';
?>

    <section class="form-section">
        <h2>Вхід у систему</h2>

        <?php if (!empty($error_message)): ?>
            <p style="color: red; font-weight: bold;"><?php echo $error_message; ?></p>
        <?php endif; ?>

        <form action="login.php" method="post">
            <div style="margin-bottom: 10px;">
                <label>Email:</label><br>
                <input type="email" name="email" required>
            </div>
            <div style="margin-bottom: 10px;">
                <label>Пароль:</label><br>
                <input type="password" name="password" required>
            </div>
            <button type="submit">Увійти</button>
        </form>

        <p>Не маєш акаунта? <a href="./form.php">Реєстрація</a></p>
    </section>

<?php
require_once './footer.php';
?>