<?php
declare(strict_types=1);

require __DIR__ . '/../app/database.php';
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/Models/UserRepository.php';

$input = json_decode(stream_get_contents(STDIN), true);
$email = readEmail($input['email'] ?? null);
$password = $input['password'] ?? null;

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || !validPassword($password)) {
    fwrite(STDERR, "Укажите корректный email и пароль от 8 символов до 72 байт.\n");
    exit(1);
}

try {
    $users = new UserRepository(connectDatabase());
    $users->create('Администратор', $email, password_hash($password, PASSWORD_DEFAULT), 'admin');
} catch (PDOException $error) {
    $message = (int) ($error->errorInfo[1] ?? 0) === 1062
        ? 'Этот email уже используется.'
        : 'Не удалось создать администратора. Проверьте подключение к базе.';
    fwrite(STDERR, $message . "\n");
    exit(1);
}

echo "Администратор создан.\n";
