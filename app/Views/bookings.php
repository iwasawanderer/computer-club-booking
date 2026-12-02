<?php if ($data['notice'] !== ''): ?>
    <p class="status ready" role="status"><?= h($data['notice']) ?></p>
<?php endif; ?>
<?php if ($data['error'] !== ''): ?>
    <p class="form-error" role="alert"><?= h($data['error']) ?></p>
<?php endif; ?>

<?php if ($data['bookings'] === []): ?>
    <p>У вас пока нет броней.</p>
    <a class="page-link" href="/booking">Посмотреть доступные места</a>
<?php else: ?>
    <div class="booking-table">
        <table>
            <thead>
                <tr>
                    <th scope="col">Компьютер</th>
                    <th scope="col">Зона</th>
                    <th scope="col">Дата и время (МСК)</th>
                    <th scope="col">Статус</th>
                    <th scope="col">Действия</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data['bookings'] as $booking): ?>
                    <tr>
                        <td><?= h($booking['label']) ?></td>
                        <td><?= h($booking['zone']) ?></td>
                        <td><?= h($booking['local_start']->format('d.m.Y, H:i')) ?>–<?= h($booking['local_start']->modify('+1 hour')->format('H:i')) ?></td>
                        <td>
                            <?php if ($booking['cancelled_at'] !== null): ?>
                                Отменена
                            <?php elseif ($booking['finished']): ?>
                                Завершена
                            <?php else: ?>
                                Подтверждена
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($booking['can_cancel']): ?>
                                <form method="post" action="/bookings/cancel">
                                    <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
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
