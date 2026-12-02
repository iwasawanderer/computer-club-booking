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

    public function confirmation(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }

        [$slot, $computerId] = $this->readSelection($_GET);
        if ($slot === null || $computerId === false) {
            http_response_code(422);
            $this->renderAvailability($slot, 'Выберите компьютер и будущий час в пределах расписания клуба.');
            return;
        }

        $computer = $this->computers->findForSlot($computerId, $this->schedule->toDatabase($slot));
        if ($computer === null || !$computer['is_bookable'] || $computer['is_reserved']) {
            $this->renderConflict($slot);
            return;
        }

        $date = $slot->format('Y-m-d');
        $time = $slot->format('H:i');
        $backUrl = '/booking?' . http_build_query(['date' => $date, 'time' => $time]);
        renderPage('Подтверждение брони', 'booking-confirmation', $this->currentUser, [
            'computer' => $computer,
            'slot' => $slot,
            'date' => $date,
            'time' => $time,
            'backUrl' => $backUrl,
        ]);
    }

    public function create(): void
    {
        if ($this->currentUser === null) {
            redirect('/login');
        }

        [$slot, $computerId] = $this->readSelection($_POST);
        if ($slot === null || $computerId === false) {
            http_response_code(422);
            $this->renderAvailability($slot, 'Выберите компьютер и будущий час в пределах расписания клуба.');
            return;
        }

        if (!$this->bookings->create((int) $this->currentUser['id'], $computerId, $this->schedule->toDatabase($slot))) {
            $this->renderConflict($slot);
            return;
        }

        $_SESSION['booking_notice'] = 'Бронь создана.';
        redirect('/bookings');
    }

    private function readSelection(array $input): array
    {
        $slot = $this->schedule->parse($input['date'] ?? null, $input['time'] ?? null);
        $computerId = filter_var($input['computer_id'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 4294967295],
        ]);

        return [$slot, $computerId];
    }

    private function renderConflict(DateTimeImmutable $slot): void
    {
        http_response_code(409);
        $this->renderAvailability($slot, 'Место уже занято или недоступно. Выберите другой ПК или час.');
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

        if (!$this->bookings->cancel($bookingId, (int) $this->currentUser['id'])) {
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
        $bookings = array_map($this->schedule->describe(...), $records);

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
