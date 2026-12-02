<?php
declare(strict_types=1);

final class HomeController
{
    public function __construct(private ComputerRepository $computers)
    {
    }

    public function index(): void
    {
        $zones = $this->computers->listByZone();
        require __DIR__ . '/../Views/home.php';
    }
}
