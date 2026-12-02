<?php
declare(strict_types=1);

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function renderPage(string $title, string $view, ?array $currentUser, array $data = []): void
{
    require __DIR__ . '/layout.php';
}
