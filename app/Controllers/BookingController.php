<?php
declare(strict_types=1);

final class BookingController
{
    public function __construct(
        private BookingRepository $bookings,
        private ComputerRepository $computers,
        private BookingSchedule $schedule,
        private ?array $currentUser
    ) {
    }

    public function availability(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }

        $next = $this->schedule->nextSlot();
        $date = $_GET['date'] ?? $next->format('Y-m-d');
        $time = $_GET['time'] ?? $next->format('H:i');
        $slot = $this->schedule->parse($date, $time);

        if ($slot === null) {
            http_response_code(422);
            $this->renderAvailability(null, 'Выберите будущую дату и час в пределах расписания клуба.');
            return;
        }

        $this->renderAvailability($slot);
    }

    public function create(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }

        $slot = $this->schedule->parse($_POST['date'] ?? null, $_POST['time'] ?? null);
        $computerId = filter_var($_POST['computer_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 4294967295],
        ]);

        if ($slot === null || $computerId === false) {
            http_response_code(422);
            $this->renderAvailability($slot, 'Выберите компьютер и будущий час в пределах расписания клуба.');
            return;
        }

        if (!$this->bookings->create((int) $this->currentUser['id'], $computerId, $this->schedule->toDatabase($slot))) {
            http_response_code(409);
            $this->renderAvailability($slot, 'Место уже занято или недоступно. Выберите другой ПК или час.');
            return;
        }

        $_SESSION['booking_notice'] = 'Бронь создана.';
        redirect('/bookings');
    }

    public function mine(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }

        $this->renderMine();
    }

    public function cancel(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }

        $bookingId = filter_var($_POST['booking_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 4294967295],
        ]);
        if ($bookingId === false) {
            http_response_code(422);
            $this->renderMine('Проверьте номер брони.');
            return;
        }

        if (!$this->bookings->cancelForUser($bookingId, (int) $this->currentUser['id'])) {
            http_response_code(404);
            $this->renderMine('Бронь, которую можно отменить, не найдена.');
            return;
        }

        $_SESSION['booking_notice'] = 'Бронь отменена.';
        redirect('/bookings');
    }

    private function renderMine(string $error = ''): void
    {
        $records = $this->bookings->listForUser((int) $this->currentUser['id']);
        $bookings = [];
        foreach ($records as $record) {
            $start = $this->schedule->fromDatabase($record['starts_at']);
            $record['local_start'] = $start;
            $record['finished'] = $this->schedule->hasEnded($start);
            $record['can_cancel'] = $record['cancelled_at'] === null && $this->schedule->isFuture($start);
            $bookings[] = $record;
        }

        $notice = $_SESSION['booking_notice'] ?? '';
        unset($_SESSION['booking_notice']);
        renderPage('Мои брони', 'bookings', $this->currentUser, compact('bookings', 'notice', 'error'));
    }

    private function renderAvailability(?DateTimeImmutable $slot, string $error = ''): void
    {
        $selected = $slot ?? $this->schedule->nextSlot();
        $zones = $slot === null ? [] : $this->computers->listByZone($this->schedule->toDatabase($slot));

        renderPage('Бронирование', 'booking', $this->currentUser, [
            'slot' => $slot,
            'date' => $selected->format('Y-m-d'),
            'time' => $selected->format('H:i'),
            'today' => $this->schedule->today(),
            'hours' => $this->schedule->hours(),
            'zones' => $zones,
            'error' => $error,
        ]);
    }
}
