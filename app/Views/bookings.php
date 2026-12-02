<?php if ($data['created']): ?>
    <p class="status ready" role="status">Бронь создана.</p>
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
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
