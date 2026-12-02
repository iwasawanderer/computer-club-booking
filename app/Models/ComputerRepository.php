<?php
declare(strict_types=1);

final class ComputerRepository
{
    private const SLOT_QUERY =
        'SELECT z.name AS zone, c.id, c.label, c.is_bookable, b.id IS NOT NULL AS is_reserved
         FROM computers c
         INNER JOIN zones z ON z.id = c.zone_id
         LEFT JOIN bookings b ON b.computer_id = c.id AND b.occupied_at = ?';

    public function __construct(private PDO $database)
    {
    }

    public function listByZone(?string $startsAt = null): array
    {
        $rows = $this->database->prepare(self::SLOT_QUERY . ' ORDER BY z.id, c.label');
        $rows->execute([$startsAt]);

        $zones = [];
        foreach ($rows as $computer) {
            $zones[$computer['zone']][] = $computer;
        }

        return $zones;
    }

    public function findForSlot(int $computerId, string $startsAt): ?array
    {
        $statement = $this->database->prepare(self::SLOT_QUERY . ' WHERE c.id = ?');
        $statement->execute([$startsAt, $computerId]);

        return $statement->fetch() ?: null;
    }

    public function setBookable(int $computerId, bool $isBookable): bool
    {
        $statement = $this->database->prepare('UPDATE computers SET is_bookable = ? WHERE id = ?');
        $statement->execute([(int) $isBookable, $computerId]);
        if ($statement->rowCount() === 1) {
            return true;
        }

        $exists = $this->database->prepare('SELECT 1 FROM computers WHERE id = ?');
        $exists->execute([$computerId]);

        return (bool) $exists->fetchColumn();
    }
}
