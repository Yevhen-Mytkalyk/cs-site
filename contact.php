<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
echo "Ласкаво просимо, " . htmlspecialchars($_SESSION['user_name']);
?>
<?php require_once './header.php'; ?>

?>
    <div class="container">

        <section class="form-section">
            <h2>Contact Us</h2>

            <form action="send.php" method="POST">
                <input type="text" name="name" placeholder="Ваше ім'я" required>

                <input type="email" name="email" placeholder="Email" required>

                <textarea name="message" placeholder="Ваше повідомлення" required></textarea>

                <button type="submit">Відправити</button>
            </form>
        </section>

    </div>

<?php require_once './footer.php'; ?>