<?php if ($data['zones'] === []): ?>
    <p>В клубе пока нет компьютеров.</p>
<?php endif; ?>

<div class="zones">
    <?php foreach ($data['zones'] as $name => $computers): ?>
        <section class="zone">
            <h2><?= h((string) $name) ?></h2>
            <ul>
                <?php foreach ($computers as $computer): ?>
                    <li>
                        <strong><?= h($computer['label']) ?></strong>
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
