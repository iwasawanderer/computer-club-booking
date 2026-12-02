<?php
declare(strict_types=1);

final class BookingSchedule
{
    private const OPEN_HOUR = 10;
    private const CLOSE_HOUR = 22;

    private DateTimeImmutable $now;

    public function __construct()
    {
        $this->now = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
    }

    public function today(): string
    {
        return $this->now->format('Y-m-d');
    }

    public function currentDay(): DateTimeImmutable
    {
        return $this->now->setTime(0, 0);
    }

    public function hours(): array
    {
        return array_map(
            static fn (int $hour): string => sprintf('%02d:00', $hour),
            range(self::OPEN_HOUR, self::CLOSE_HOUR - 1)
        );
    }

    public function nextSlot(): DateTimeImmutable
    {
        $nextHour = max(self::OPEN_HOUR, (int) $this->now->format('G') + 1);
        if ($nextHour >= self::CLOSE_HOUR) {
            return $this->now->modify('+1 day')->setTime(self::OPEN_HOUR, 0);
        }

        return $this->now->setTime($nextHour, 0);
    }

    public function parseDay(mixed $date): ?DateTimeImmutable
    {
        if (!is_string($date) || !preg_match('/\A[1-9]\d{3}-\d{2}-\d{2}\z/', $date)) {
            return null;
        }

        $day = DateTimeImmutable::createFromFormat('!Y-m-d', $date, $this->now->getTimezone());

        return $day !== false && $day->format('Y-m-d') === $date ? $day : null;
    }

    public function parse(mixed $date, mixed $time): ?DateTimeImmutable
    {
        $day = $this->parseDay($date);
        if ($day === null || !is_string($time) || !in_array($time, $this->hours(), true)) {
            return null;
        }

        $slot = $day->setTime((int) substr($time, 0, 2), 0);

        return $slot > $this->now ? $slot : null;
    }

    public function toDatabase(DateTimeImmutable $slot): string
    {
        return $slot->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }

    public function describe(array $booking): array
    {
        $start = (new DateTimeImmutable($booking['starts_at'], new DateTimeZone('UTC')))
            ->setTimezone($this->now->getTimezone());
        $cancelled = $booking['cancelled_at'] !== null;
        $booking['local_start'] = $start;
        $booking['can_cancel'] = !$cancelled && $start > $this->now;
        $booking['status'] = match (true) {
            $cancelled => 'Отменена',
            $start->modify('+1 hour') <= $this->now => 'Завершена',
            default => 'Подтверждена',
        };

        return $booking;
    }
}
