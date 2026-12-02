<?php
declare(strict_types=1);

function startSession(): void
{
    session_name('ClubBooking');
    if (!session_start([
        'use_strict_mode' => 1,
        'use_only_cookies' => 1,
        'cookie_path' => '/',
        'cookie_httponly' => 1,
        'cookie_samesite' => 'Lax',
        'cookie_secure' => ($_SERVER['HTTPS'] ?? '') === 'on',
    ])) {
        throw new RuntimeException('Could not start the session');
    }
}

function csrfToken(): string
{
    return $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
}

function signIn(int $userId): never
{
    if (!session_regenerate_id(true)) {
        throw new RuntimeException('Could not change the session identifier');
    }

    $_SESSION = ['user_id' => $userId];
    redirect('/account');
}

function redirect(string $path): never
{
    header('Location: ' . $path, true, 303);
    exit;
}

function readEmail(mixed $value): string
{
    return is_string($value) && strlen($value) <= 254 ? strtolower(trim($value)) : '';
}

function validPassword(mixed $password): bool
{
    return is_string($password)
        && strlen($password) <= 72
        && !str_contains($password, "\0")
        && preg_match('/\A.{8,}\z/us', $password) === 1;
}
