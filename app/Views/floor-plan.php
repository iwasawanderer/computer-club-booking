<?php if ($data['zones'] === []): ?>
    <p>В клубе пока нет компьютеров.</p>
    <?php return; ?>
<?php endif; ?>

<?php
$allowBooking = isset($data['slot']);
$zones = $data['zones'];
if (isset($zones['VIP'])) {
    $zones = ['VIP' => $zones['VIP']] + $zones;
}
?>
<div class="floor-scroll" role="region" aria-label="План помещений клуба" tabindex="0">
    <div class="floor-plan">
        <div class="floor-rooms">
            <?php foreach ($zones as $name => $computers): ?>
                <?php
                $isVip = $name === 'VIP';
                $seatsPerRow = $isVip ? count($computers) : intdiv(count($computers) + 1, 2);
                $seatRows = array_chunk($computers, $seatsPerRow);
                ?>
                <section class="floor-room<?= $isVip ? ' floor-room-vip' : '' ?>" aria-label="<?= h((string) $name) ?>">
                    <h2><?= h((string) $name) ?></h2>
                    <?php foreach ($seatRows as $rowIndex => $row): ?>
                        <?php if ($rowIndex > 0): ?>
                            <div class="floor-aisle" aria-hidden="true"></div>
                        <?php endif; ?>
                        <ul class="floor-row" style="--seat-columns: <?= $seatsPerRow ?>">
                            <?php foreach ($row as $computer): ?>
                                <?php
                                $status = !$computer['is_bookable'] ? 'maintenance' : ($computer['is_reserved'] ? 'reserved' : 'ready');
                                $statusText = match ($status) {
                                    'maintenance' => 'Закрыт',
                                    'reserved' => 'Занят',
                                    'ready' => $allowBooking ? 'Свободен' : 'Работает',
                                };
                                $canBook = $allowBooking && $status === 'ready';
                                ?>
                                <li>
                                    <?php if ($canBook): ?>
                                        <form method="post" action="/booking">
                                            <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
                                            <input type="hidden" name="date" value="<?= h($data['date']) ?>">
                                            <input type="hidden" name="time" value="<?= h($data['time']) ?>">
                                            <input type="hidden" name="computer_id" value="<?= (int) $computer['id'] ?>">
                                            <button class="seat-cell seat-ready" type="submit"
                                                    aria-label="Забронировать <?= h($computer['label']) ?>">
                                    <?php else: ?>
                                        <div class="seat-cell seat-<?= h($status) ?>">
                                    <?php endif; ?>
                                            <span class="seat-monitor" aria-hidden="true"></span>
                                            <strong><?= h($computer['label']) ?></strong>
                                            <span class="seat-status"><?= h($statusText) ?></span>
                                    <?php if ($canBook): ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        </div>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endforeach; ?>
                    <?php if ($name === 'Стандарт'): ?>
                        <div class="floor-door" role="img" aria-label="Вход в клуб" title="Вход в клуб"></div>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>
        </div>
    </div>
</div>
