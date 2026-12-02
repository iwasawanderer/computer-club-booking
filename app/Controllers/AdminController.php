<?php
declare(strict_types=1);

final class AdminController
{
    public function __construct(
        private BookingRepository $bookings,
        private ComputerRepository $computers,
        private BookingSchedule $schedule,
        private array $currentUser
    ) {
    }

    public function index(): void
    {
        $day = $this->schedule->parseDay($_GET['date'] ?? $this->schedule->today());
        if ($day === null) {
            http_response_code(422);
            $this->render($this->schedule->currentDay(), 'Укажите корректную дату.');
            return;
        }

        $this->render($day);
    }

    public function cancelBooking(): void
    {
        $bookingId = $this->readId($_POST['booking_id'] ?? null);
        if ($bookingId === false) {
            $this->reject(422, 'Проверьте номер брони.');
            return;
        }
        if (!$this->bookings->cancel($bookingId, null)) {
            $this->reject(404, 'Бронь, которую можно отменить, не найдена.');
            return;
        }

        $this->complete('Бронь отменена.');
    }

    public function changeComputer(): void
    {
        $computerId = $this->readId($_POST['computer_id'] ?? null);
        $bookable = $_POST['is_bookable'] ?? null;
        if ($computerId === false || !in_array($bookable, ['0', '1'], true)) {
            $this->reject(422, 'Проверьте компьютер и выбранное действие.');
            return;
        }
        if (!$this->computers->setBookable($computerId, $bookable === '1')) {
            $this->reject(404, 'Компьютер не найден.');
            return;
        }

        $this->complete($bookable === '1' ? 'ПК открыт для бронирования.' : 'ПК закрыт для новых броней.');
    }

    private function render(DateTimeImmutable $day, string $error = ''): void
    {
        $records = $this->bookings->listForDay(
            $this->schedule->toDatabase($day),
            $this->schedule->toDatabase($day->modify('+1 day'))
        );
        $bookings = array_map($this->schedule->describe(...), $records);
        $notice = $_SESSION['admin_notice'] ?? '';
        unset($_SESSION['admin_notice']);

        renderPage('Панель администратора', 'admin', $this->currentUser, [
            'date' => $day->format('Y-m-d'),
            'bookings' => $bookings,
            'zones' => $this->computers->listByZone(),
            'notice' => $notice,
            'error' => $error,
        ]);
    }

    private function readId(mixed $value): int|false
    {
        return filter_var($value, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 4294967295],
        ]);
    }

    private function formDay(): DateTimeImmutable
    {
        return $this->schedule->parseDay($_POST['date'] ?? null) ?? $this->schedule->currentDay();
    }

    private function reject(int $status, string $message): void
    {
        http_response_code($status);
        $this->render($this->formDay(), $message);
    }

    private function complete(string $message): never
    {
        $_SESSION['admin_notice'] = $message;
        redirect('/admin?date=' . $this->formDay()->format('Y-m-d'));
    }
}
