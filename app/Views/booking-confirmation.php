<dl class="account-details">
    <dt>Компьютер</dt>
    <dd><?= h($data['computer']['label']) ?></dd>
    <dt>Зона</dt>
    <dd><?= h($data['computer']['zone']) ?></dd>
    <dt>Дата</dt>
    <dd><?= h($data['slot']->format('d.m.Y')) ?></dd>
    <dt>Время (МСК)</dt>
    <dd><?= h($data['slot']->format('H:i')) ?>–<?= h($data['slot']->modify('+1 hour')->format('H:i')) ?></dd>
</dl>

<form class="confirmation-actions" method="post" action="/booking">
    <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
    <input type="hidden" name="date" value="<?= h($data['date']) ?>">
    <input type="hidden" name="time" value="<?= h($data['time']) ?>">
    <input type="hidden" name="computer_id" value="<?= (int) $data['computer']['id'] ?>">
    <button class="primary-button" type="submit">Подтвердить бронь</button>
    <a class="page-link" href="<?= h($data['backUrl']) ?>">Вернуться к схеме</a>
</form>
