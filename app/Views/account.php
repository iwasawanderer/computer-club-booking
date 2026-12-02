<dl class="account-details">
    <dt>Имя</dt>
    <dd><?= h($currentUser['name']) ?></dd>
    <dt>Email</dt>
    <dd><?= h($currentUser['email']) ?></dd>
    <dt>Роль</dt>
    <dd><?= $currentUser['role'] === 'admin' ? 'Администратор' : 'Посетитель' ?></dd>
</dl>
