<?php
declare(strict_types=1);

final class HomeController
{
    public function __construct(private ComputerRepository $computers, private ?array $currentUser)
    {
    }

    public function index(): void
    {
        $zones = $this->computers->listByZone();
        renderPage('Компьютеры клуба', 'home', $this->currentUser, ['zones' => $zones]);
    }
}
