<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Компьютеры клуба</title>
    <link rel="stylesheet" href="/styles.css">
</head>
<body>
<main>
    <h1>Компьютеры клуба</h1>
    <?php if ($zones === []): ?>
        <p>В клубе пока нет компьютеров.</p>
    <?php endif; ?>

    <div class="zones">
        <?php foreach ($zones as $name => $computers): ?>
            <section class="zone">
                <h2><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></h2>
                <ul>
                    <?php foreach ($computers as $computer): ?>
                        <li>
                            <strong><?= htmlspecialchars($computer['label'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <?php if ($computer['is_bookable']): ?>
                                <span class="status ready">Работает</span>
                            <?php else: ?>
                                <span class="status maintenance">На обслуживании</span>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </div>
</main>
</body>
</html>
