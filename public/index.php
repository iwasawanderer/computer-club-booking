<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
header('Content-Type: text/html; charset=utf-8');

if ($path !== '/') {
    http_response_code(404);
    echo 'Страница не найдена.';
    return;
}

if ($method !== 'GET' && $method !== 'HEAD') {
    http_response_code(405);
    header('Allow: GET, HEAD');
    echo 'Метод запроса не поддерживается.';
    return;
}

require __DIR__ . '/../app/database.php';
require __DIR__ . '/../app/Models/ComputerRepository.php';
require __DIR__ . '/../app/Controllers/HomeController.php';

try {
    $repository = new ComputerRepository(connectDatabase());
    $controller = new HomeController($repository);
    $controller->index();
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(503);
    echo 'База данных недоступна. Попробуйте позже.';
}
