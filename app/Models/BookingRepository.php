<?php
declare(strict_types=1);

final class BookingRepository
{
    public function __construct(private PDO $database)
    {
    }

    public function create(int $userId, int $computerId, string $startsAt): bool
    {
        $this->database->beginTransaction();

        try {
            $computer = $this->database->prepare('SELECT is_bookable FROM computers WHERE id = ? FOR UPDATE');
            $computer->execute([$computerId]);
            if ((int) $computer->fetchColumn() !== 1) {
                $this->database->rollBack();
                return false;
            }

            $booking = $this->database->prepare(
                'INSERT INTO bookings (user_id, computer_id, starts_at)
                 SELECT ?, ?, ? WHERE ? > UTC_TIMESTAMP()'
            );
            $booking->execute([$userId, $computerId, $startsAt, $startsAt]);
            $created = $booking->rowCount() === 1;
            $this->database->commit();

            return $created;
        } catch (Throwable $error) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }
            if ($error instanceof PDOException && (int) ($error->errorInfo[1] ?? 0) === 1062) {
                return false;
            }

            throw $error;
        }
    }

    public function listForUser(int $userId): array
    {
        $statement = $this->database->prepare(
            'SELECT b.id, b.starts_at, b.cancelled_at, c.label, z.name AS zone
             FROM bookings b
             INNER JOIN computers c ON c.id = b.computer_id
             INNER JOIN zones z ON z.id = c.zone_id
             WHERE b.user_id = ?
             ORDER BY b.starts_at DESC, b.id DESC'
        );
        $statement->execute([$userId]);

        return $statement->fetchAll();
    }

    public function listForDay(string $start, string $end): array
    {
        $statement = $this->database->prepare(
            'SELECT b.id, b.starts_at, b.cancelled_at, c.label, z.name AS zone, u.name AS customer, u.email
             FROM bookings b
             INNER JOIN computers c ON c.id = b.computer_id
             INNER JOIN zones z ON z.id = c.zone_id
             INNER JOIN users u ON u.id = b.user_id
             WHERE b.starts_at >= ? AND b.starts_at < ?
             ORDER BY b.starts_at, z.id, c.label, b.id'
        );
        $statement->execute([$start, $end]);

        return $statement->fetchAll();
    }

    public function cancel(int $bookingId, ?int $userId): bool
    {
        $sql = 'UPDATE bookings SET cancelled_at = UTC_TIMESTAMP()
                WHERE id = ? AND cancelled_at IS NULL AND starts_at > UTC_TIMESTAMP()';
        $parameters = [$bookingId];
        if ($userId !== null) {
            $sql .= ' AND user_id = ?';
            $parameters[] = $userId;
        }

        $statement = $this->database->prepare($sql);
        $statement->execute($parameters);

        return $statement->rowCount() === 1;
    }
}
