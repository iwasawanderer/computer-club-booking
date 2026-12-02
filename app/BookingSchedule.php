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

    public function parse(mixed $date, mixed $time): ?DateTimeImmutable
    {
        if (!is_string($date) || !preg_match('/\A\d{4}-\d{2}-\d{2}\z/', $date)
            || !is_string($time) || !in_array($time, $this->hours(), true)) {
            return null;
        }

        $value = $date . ' ' . $time;
        $slot = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $value, $this->now->getTimezone());
        if ($slot === false || $slot->format('Y-m-d H:i') !== $value || !$this->isFuture($slot)) {
            return null;
        }

        return $slot;
    }

    public function toDatabase(DateTimeImmutable $slot): string
    {
        return $slot->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }

    public function fromDatabase(string $value): DateTimeImmutable
    {
        return (new DateTimeImmutable($value, new DateTimeZone('UTC')))->setTimezone($this->now->getTimezone());
    }

    public function hasEnded(DateTimeImmutable $slot): bool
    {
        return $slot->modify('+1 hour') <= $this->now;
    }

    public function isFuture(DateTimeImmutable $slot): bool
    {
        return $slot > $this->now;
    }
}
