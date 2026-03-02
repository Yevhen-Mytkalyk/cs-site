<?php
    require_once './header.php';
?>

    <section class="form-section">
        <form action="send.php" method="POST">
            <h2>Реєстрація</h2>

            <input type="text" name="name" placeholder="Ваше ім'я" required>

            <input type="email" name="email" placeholder="Email" required>

            <input type="password" name="password" placeholder="Введіть пароль" required>

            <button type="submit">Відправити</button>
            <p>Вже маєш акаунт?<a href="./login.php"> Увійти</a></p>
        </form>
    </section>

<?php
require_once './footer.php';