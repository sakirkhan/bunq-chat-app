<?php
namespace ChatApp\Repository;

use ChatApp\Database\Connection;
use PDO;

class UserRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::get();
    }

    public function create(string $username): array
    {
        $stmt = $this->pdo->prepare('INSERT INTO users(username) VALUES (:username)');
        $stmt->execute(['username' => $username]);
        $id = (int)$this->pdo->lastInsertId();
        return ['id' => $id, 'username' => $username];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM users WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
