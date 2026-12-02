<?php $isAdmin = ($currentUser['role'] ?? null) === 'admin'; ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($title) ?></title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<header class="site-header">
    <nav class="navigation" aria-label="Основная навигация">
        <a class="brand" href="/">Компьютерный клуб</a>
        <div class="navigation-links">
            <?php if (!$isAdmin): ?>
                <a href="/booking">Бронирование</a>
            <?php endif; ?>
            <?php if ($currentUser === null): ?>
                <a href="/login">Войти</a>
                <a href="/register">Регистрация</a>
            <?php else: ?>
                <?php if (!$isAdmin): ?>
                    <a href="/bookings">Мои брони</a>
                <?php endif; ?>
                <a href="/account">Личный кабинет</a>
                <?php if ($isAdmin): ?>
                    <a href="/admin">Администрирование</a>
                <?php endif; ?>
                <form method="post" action="/logout">
                    <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                    <button class="nav-button" type="submit">Выйти</button>
                </form>
            <?php endif; ?>
        </div>
    </nav>
</header>
<main>
    <h1><?= h($title) ?></h1>
    <?php require __DIR__ . '/' . $view . '.php'; ?>
</main>
</body>
</html>
