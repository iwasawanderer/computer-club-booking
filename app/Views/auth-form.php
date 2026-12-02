<form class="account-form" method="post" action="<?= $data['registration'] ? '/register' : '/login' ?>">
    <input type="hidden" name="csrf" value="<?= h(csrfToken()) ?>">
    <?php if ($data['error'] !== ''): ?>
        <p class="form-error" role="alert"><?= h($data['error']) ?></p>
    <?php endif; ?>

    <?php if ($data['registration']): ?>
        <label for="name">Имя</label>
        <input id="name" name="name" value="<?= h($data['name']) ?>" autocomplete="name" maxlength="100" required>
    <?php endif; ?>

    <label for="email">Email</label>
    <input id="email" name="email" type="email" value="<?= h($data['email']) ?>" autocomplete="username" maxlength="254" required>

    <label for="password">Пароль</label>
    <input id="password" name="password" type="password"
           autocomplete="<?= $data['registration'] ? 'new-password' : 'current-password' ?>"
           <?= $data['registration'] ? 'minlength="8"' : '' ?> required>

    <button class="primary-button" type="submit"><?= $data['registration'] ? 'Зарегистрироваться' : 'Войти' ?></button>
</form>
