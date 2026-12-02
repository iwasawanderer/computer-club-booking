<?php
declare(strict_types=1);

final class ComputerRepository
{
    public function __construct(private PDO $database)
    {
    }

    public function listByZone(): array
    {
        $rows = $this->database->query(
            'SELECT z.name AS zone, c.label, c.is_bookable
             FROM computers c
             INNER JOIN zones z ON z.id = c.zone_id
             ORDER BY z.id, c.label'
        );

        $zones = [];
        foreach ($rows as $computer) {
            $zones[$computer['zone']][] = $computer;
        }

        return $zones;
    }
}
