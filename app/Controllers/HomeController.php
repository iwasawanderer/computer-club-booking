<?php
declare(strict_types=1);

final class HomeController
{
    public function __construct(private ComputerRepository $computers)
    {
    }

    public function index(?array $currentUser): void
    {
        $zones = $this->computers->listByZone();
        renderPage('Компьютеры клуба', 'home', $currentUser, ['zones' => $zones]);
    }
}
