<?php
declare(strict_types=1);

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'] === 'HEAD' ? 'GET' : $_SERVER['REQUEST_METHOD'];
header('Content-Type: text/html; charset=utf-8');

$routes = [
    '/' => ['GET' => [HomeController::class, 'index']],
    '/register' => [
        'GET' => [AuthController::class, 'registrationForm'],
        'POST' => [AuthController::class, 'register'],
    ],
    '/login' => [
        'GET' => [AuthController::class, 'loginForm'],
        'POST' => [AuthController::class, 'login'],
    ],
    '/logout' => ['POST' => [AuthController::class, 'logout']],
    '/account' => ['GET' => [AuthController::class, 'account']],
    '/admin' => ['GET' => [AdminController::class, 'index']],
    '/admin/bookings/cancel' => ['POST' => [AdminController::class, 'cancelBooking']],
    '/admin/computers/availability' => ['POST' => [AdminController::class, 'changeComputer']],
    '/booking' => [
        'GET' => [BookingController::class, 'availability'],
        'POST' => [BookingController::class, 'create'],
    ],
    '/booking/confirm' => ['GET' => [BookingController::class, 'confirmation']],
    '/bookings' => ['GET' => [BookingController::class, 'mine']],
    '/bookings/cancel' => ['POST' => [BookingController::class, 'cancel']],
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
require __DIR__ . '/../app/BookingSchedule.php';
require __DIR__ . '/../app/Views/renderer.php';
require __DIR__ . '/../app/Models/ComputerRepository.php';
require __DIR__ . '/../app/Models/UserRepository.php';
require __DIR__ . '/../app/Models/BookingRepository.php';
require __DIR__ . '/../app/Controllers/HomeController.php';
require __DIR__ . '/../app/Controllers/AuthController.php';
require __DIR__ . '/../app/Controllers/BookingController.php';
require __DIR__ . '/../app/Controllers/AdminController.php';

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
    if ($currentUser !== null && in_array($path, ['/login', '/register'], true)) {
        redirect('/account');
    }

    [$controllerClass, $action] = $routes[$path][$method];
    $requiredRole = match ($controllerClass) {
        AdminController::class => 'admin',
        BookingController::class => 'customer',
        default => null,
    };
    if ($requiredRole !== null) {
        if ($currentUser === null) {
            redirect('/login');
        }
        if ($currentUser['role'] !== $requiredRole) {
            http_response_code(403);
            renderPage('Доступ запрещён', 'notice', $currentUser, [
                'message' => $requiredRole === 'admin'
                    ? 'Эта страница доступна администратору клуба.'
                    : 'Бронирование доступно посетителям клуба.',
            ]);
            return;
        }
    }

    $controller = match ($controllerClass) {
        HomeController::class => new HomeController(new ComputerRepository($database), $currentUser),
        AuthController::class => new AuthController($users, $currentUser),
        BookingController::class => new BookingController(
            new BookingRepository($database),
            new ComputerRepository($database),
            new BookingSchedule(),
            $currentUser
        ),
        AdminController::class => new AdminController(
            new BookingRepository($database),
            new ComputerRepository($database),
            new BookingSchedule(),
            $currentUser
        ),
    };
    $controller->$action();
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(503);
    echo 'База данных недоступна. Попробуйте позже.';
}
