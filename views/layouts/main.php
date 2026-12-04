<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ghost MVC</title>
</head>
<body>
<header>
    <nav>
        <a href="<?= app()->route->getUrl('/') ?>">Статьи</a>
        <a href="<?= app()->route->getUrl('/hello') ?>">Закрытая страница</a>
        <?php if (!app()->auth::check()): ?>
            <a href="<?= app()->route->getUrl('/login') ?>">Вход</a>
            <a href="<?= app()->route->getUrl('/signup') ?>">Регистрация</a>
        <?php else: ?>
            <a href="<?= app()->route->getUrl('/logout') ?>">
                Выход (<?= htmlspecialchars(app()->auth::user()->name) ?>)
            </a>
        <?php endif; ?>
    </nav>
</header>
<main>
    <?= $content ?? '' ?>
</main>
</body>
</html>