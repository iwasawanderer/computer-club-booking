<p>Клуб открыт с 10:00 до 22:00 по Москве. Один слот длится час.</p>

<form class="booking-filters" method="get" action="/booking">
    <label for="booking-date">Дата
        <input id="booking-date" name="date" type="date" min="<?= h($data['today']) ?>" value="<?= h($data['date']) ?>" required>
    </label>
    <label for="booking-time">Время начала
        <select id="booking-time" name="time">
            <?php foreach ($data['hours'] as $hour): ?>
                <option value="<?= h($hour) ?>" <?= $data['time'] === $hour ? 'selected' : '' ?>><?= h($hour) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <button class="primary-button" type="submit">Показать места</button>
</form>

<?php if ($data['error'] !== ''): ?>
    <p class="form-error" role="alert"><?= h($data['error']) ?></p>
<?php endif; ?>

<?php if ($data['slot'] !== null): ?>
    <p class="slot-heading"><strong><?= h($data['slot']->format('d.m.Y, H:i')) ?>–<?= h($data['slot']->modify('+1 hour')->format('H:i')) ?></strong></p>
    <?php if ($data['zones'] !== []): ?>
        <p class="floor-help">Нажмите на свободный ПК, чтобы забронировать его.</p>
    <?php endif; ?>
    <?php require __DIR__ . '/floor-plan.php'; ?>
<?php endif; ?>
