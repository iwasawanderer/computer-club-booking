<?php
declare(strict_types=1);

final class UserRepository
{
    public function __construct(private PDO $database)
    {
    }

    public function findByEmail(string $email): ?array
    {
        $statement = $this->database->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $statement->execute([$email]);

        return $statement->fetch() ?: null;
    }

    public function findById(int $userId): ?array
    {
        $statement = $this->database->prepare('SELECT id, name, email, role FROM users WHERE id = ?');
        $statement->execute([$userId]);

        return $statement->fetch() ?: null;
    }

    public function create(string $name, string $email, string $passwordHash, string $role = 'customer'): int
    {
        $statement = $this->database->prepare(
            'INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $statement->execute([$name, $email, $passwordHash, $role]);

        return (int) $this->database->lastInsertId();
    }
}
