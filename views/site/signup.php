<h2>Регистрация нового пользователя</h2>
<p><?= htmlspecialchars($message ?? '') ?></p>
<form method="post">
    <label>Имя <input type="text" name="name" required></label>
    <label>Логин <input type="text" name="login" required></label>
    <label>Пароль <input type="password" name="password" required></label>
    <button type="submit">Зарегистрироваться</button>
</form>