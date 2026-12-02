<?php if ($data['notice'] !== ''): ?>
    <p class="status ready" role="status"><?= h($data['notice']) ?></p>
<?php endif; ?>
<?php if ($data['error'] !== ''): ?>
    <p class="form-error" role="alert"><?= h($data['error']) ?></p>
<?php endif; ?>

<section aria-labelledby="schedule-heading">
    <h2 id="schedule-heading">Расписание броней</h2>
    <form class="booking-filters" method="get" action="/admin">
        <label for="schedule-date">Дата
            <input id="schedule-date" name="date" type="date" value="<?= h($data['date']) ?>" required>
        </label>
        <button class="primary-button" type="submit">Показать расписание</button>
    </form>

    <?php if ($data['bookings'] === []): ?>
        <p>На эту дату броней нет.</p>
    <?php else: ?>
        <div class="booking-table">
            <table>
                <thead>
                    <tr>
                        <th scope="col">Время (МСК)</th>
                        <th scope="col">Компьютер</th>
                        <th scope="col">Посетитель</th>
                        <th scope="col">Статус</th>
                        <th scope="col">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($data['bookings'] as $booking): ?>
                        <tr>
                            <td><?= h($booking['local_start']->format('H:i')) ?>–<?= h($booking['local_start']->modify('+1 hour')->format('H:i')) ?></td>
                            <td><?= h($booking['label']) ?> <small><?= h($booking['zone']) ?></small></td>
                            <td><?= h($booking['customer']) ?> <small><?= h($booking['email']) ?></small></td>
                            <td><?= h($booking['status']) ?></td>
                            <td>
                                <?php if ($booking['can_cancel']): ?>
                                    <form method="post" action="/admin/bookings/cancel">
                                        <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                                        <input type="hidden" name="date" value="<?= h($data['date']) ?>">
                                        <input type="hidden" name="booking_id" value="<?= (int) $booking['id'] ?>">
                                        <button class="secondary-button" type="submit"
                                                aria-label="Отменить бронь №<?= (int) $booking['id'] ?>">Отменить</button>
                                    </form>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>

<section class="admin-computers" aria-labelledby="computers-heading">
    <h2 id="computers-heading">Доступность компьютеров</h2>
    <div class="zones">
        <?php foreach ($data['zones'] as $zone => $computers): ?>
            <section class="zone">
                <h3><?= h((string) $zone) ?></h3>
                <ul>
                    <?php foreach ($computers as $computer): ?>
                        <li>
                            <div>
                                <strong><?= h($computer['label']) ?></strong>
                                <small class="status <?= $computer['is_bookable'] ? 'ready' : 'maintenance' ?>">
                                    <?= $computer['is_bookable'] ? 'Доступен' : 'Закрыт для брони' ?>
                                </small>
                            </div>
                            <form method="post" action="/admin/computers/availability">
                                <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                                <input type="hidden" name="date" value="<?= h($data['date']) ?>">
                                <input type="hidden" name="computer_id" value="<?= (int) $computer['id'] ?>">
                                <input type="hidden" name="is_bookable" value="<?= $computer['is_bookable'] ? '0' : '1' ?>">
                                <button class="secondary-button" type="submit"
                                        aria-label="<?= $computer['is_bookable'] ? 'Закрыть' : 'Открыть' ?> <?= h($computer['label']) ?> для брони">
                                    <?= $computer['is_bookable'] ? 'Закрыть для брони' : 'Открыть для брони' ?>
                                </button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </section>
        <?php endforeach; ?>
    </div>
</section>
