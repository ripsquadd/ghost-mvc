<h2>Авторизация</h2>
<p><?= htmlspecialchars($message ?? '') ?></p>

<?php if (!app()->auth::check()): ?>
    <form method="post">
        <input type="hidden" name="csrf_token" value="<?= app()->auth::generateCSRF() ?>">
        <label>Логин <input type="text" name="login" required></label>
        <label>Пароль <input type="password" name="password" required></label>
        <button type="submit">Войти</button>
    </form>
<?php endif; ?>