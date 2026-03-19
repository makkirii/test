<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="action.php" method="POST">
        <h1>Регистрация</h1>

        <label for="first_name">Имя:</label>
        <input id="first_name" name="first_name" type="text" placeholder="Введите своё имя" required>

        <label for="email">Почта:</label>
        <input id="email" name="email" type="email" placeholder="name@example.ru" required>

        <label for="password">Пароль:</label>
        <input id="password" name="password" type="password" placeholder="Введите пароль" required>

        <label for="password_again">Подтвердите пароль:</label>
        <input id="password_again" name="password_again" type="password" placeholder="Повторите пароль" required>

        <label for="gender">Пол:</label>
        <select id="gender" name="gender">
            <option value="male">Мужской</option>
            <option value="female">Женский</option>
        </select>
        <button type="submit">Сохранить</button>

        <div class="agreement">
    <input type="checkbox" id="agreement" name="agreement" required>
    <label for="agreement">Создавая учетную запись, вы соглашаетесь с нашим Условием и конфиденциальностью.</label>
</div>
    </form>
</body>
</html>