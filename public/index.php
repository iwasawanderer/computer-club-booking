<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
header('Content-Type: text/html; charset=utf-8');

$routes = [
    '/' => ['GET' => 'home'],
    '/register' => ['GET' => 'registrationForm', 'POST' => 'register'],
    '/login' => ['GET' => 'loginForm', 'POST' => 'login'],
    '/logout' => ['POST' => 'logout'],
    '/account' => ['GET' => 'account'],
    '/admin' => ['GET' => 'admin'],
];

if (!isset($routes[$path])) {
    http_response_code(404);
    echo 'Страница не найдена.';
    return;
}

if (!isset($routes[$path][$method])) {
    http_response_code(405);
    $allowed = array_keys($routes[$path]);
    if (isset($routes[$path]['GET'])) {
        $allowed[] = 'HEAD';
    }
    header('Allow: ' . implode(', ', $allowed));
    echo 'Метод запроса не поддерживается.';
    return;
}

require __DIR__ . '/../app/database.php';
require __DIR__ . '/../app/auth.php';
require __DIR__ . '/../app/Views/renderer.php';
require __DIR__ . '/../app/Models/ComputerRepository.php';
require __DIR__ . '/../app/Models/UserRepository.php';
require __DIR__ . '/../app/Controllers/HomeController.php';
require __DIR__ . '/../app/Controllers/AuthController.php';

startSession();
header('Cache-Control: private, no-store');
if ($method === 'POST') {
    $submittedToken = $_POST['csrf'] ?? null;
    if (!is_string($submittedToken) || !hash_equals(csrfToken(), $submittedToken)) {
        http_response_code(403);
        echo 'Недействительный токен формы. Обновите страницу.';
        return;
    }
}

try {
    $database = connectDatabase();
    $users = new UserRepository($database);
    $userId = $_SESSION['user_id'] ?? null;
    $currentUser = is_int($userId) ? $users->findById($userId) : null;
    $action = $routes[$path][$method];

    if ($action === 'home') {
        (new HomeController(new ComputerRepository($database)))->index($currentUser);
        return;
    }

    if ($currentUser !== null && in_array($path, ['/login', '/register'], true)) {
        redirect('/account');
    }

    (new AuthController($users, $currentUser))->$action();
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(503);
    echo 'База данных недоступна. Попробуйте позже.';
}
