<?php
declare(strict_types=1);

final class AuthController
{
    public function __construct(private UserRepository $users, private ?array $currentUser)
    {
    }

    public function registrationForm(): void
    {
        $this->form(true);
    }

    public function loginForm(): void
    {
        $this->form(false);
    }

    public function register(): void
    {
        $submittedName = $_POST['name'] ?? null;
        $name = is_string($submittedName) && strlen($submittedName) <= 400 ? trim($submittedName) : '';
        $email = readEmail($_POST['email'] ?? null);
        $password = $_POST['password'] ?? null;

        if (!preg_match('/\A[^\p{C}]{1,100}\z/u', $name) || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || !validPassword($password)) {
            http_response_code(422);
            $this->form(true, 'Проверьте имя и email. Пароль должен содержать не менее 8 символов и занимать до 72 байт.', $email, $name);
            return;
        }

        try {
            $userId = $this->users->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
        } catch (PDOException $error) {
            if ((int) ($error->errorInfo[1] ?? 0) !== 1062) {
                throw $error;
            }
            http_response_code(409);
            $this->form(true, 'Этот email уже используется.', $email, $name);
            return;
        }

        signIn($userId);
    }

    public function login(): void
    {
        $email = readEmail($_POST['email'] ?? null);
        $password = $_POST['password'] ?? null;
        $user = $this->users->findByEmail($email);

        if ($user === null || !validPassword($password) || !password_verify($password, $user['password_hash'])) {
            http_response_code(401);
            $this->form(false, 'Неверный email или пароль.', $email);
            return;
        }

        signIn((int) $user['id']);
    }

    public function logout(): never
    {
        $_SESSION = [];
        $cookie = session_get_cookie_params();
        unset($cookie['lifetime']);
        $cookie['expires'] = time() - 3600;
        setcookie(session_name(), '', $cookie);
        session_destroy();

        redirect('/');
    }

    public function account(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }

        renderPage('Личный кабинет', 'account', $this->currentUser);
    }

    public function admin(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }
        if ($this->currentUser['role'] !== 'admin') {
            http_response_code(403);
            renderPage('Доступ запрещён', 'notice', $this->currentUser, ['message' => 'Эта страница доступна администратору клуба.']);
            return;
        }

        renderPage('Панель администратора', 'account', $this->currentUser);
    }

    private function form(bool $registration, string $error = '', string $email = '', string $name = ''): void
    {
        renderPage($registration ? 'Регистрация' : 'Вход', 'auth-form', null, compact('registration', 'error', 'email', 'name'));
    }
}
