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
    <h2 class="slot-heading"><?= h($data['slot']->format('d.m.Y, H:i')) ?>–<?= h($data['slot']->modify('+1 hour')->format('H:i')) ?></h2>
    <?php if ($data['zones'] === []): ?>
        <p>В клубе пока нет компьютеров.</p>
    <?php else: ?>
        <div class="zones">
            <?php foreach ($data['zones'] as $zone => $computers): ?>
                <section class="zone">
                    <h3><?= h((string) $zone) ?></h3>
                    <ul>
                        <?php foreach ($computers as $computer): ?>
                            <li>
                                <strong><?= h($computer['label']) ?></strong>
                                <?php if (!$computer['is_bookable']): ?>
                                    <span class="status maintenance">На обслуживании</span>
                                <?php elseif ($computer['is_reserved']): ?>
                                    <span class="status maintenance">Занят</span>
                                <?php else: ?>
                                    <form method="post" action="/booking">
                                        <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                                        <input type="hidden" name="date" value="<?= h($data['date']) ?>">
                                        <input type="hidden" name="time" value="<?= h($data['time']) ?>">
                                        <input type="hidden" name="computer_id" value="<?= (int) $computer['id'] ?>">
                                        <button class="primary-button" type="submit" aria-label="Забронировать <?= h($computer['label']) ?>">Забронировать</button>
                                    </form>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
<?php endif; ?>
