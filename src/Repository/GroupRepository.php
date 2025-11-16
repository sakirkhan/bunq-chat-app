<?php
namespace ChatApp\Repository;

use ChatApp\Database\Connection;
use PDO;

class GroupRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::get();
    }

    public function create(string $name): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO groups(name) VALUES (:name)');
        $stmt->execute(['name' => $name]);
        return (int)$this->pdo->lastInsertId();
    }

    public function all(): array
    {
        return $this->pdo->query('SELECT * FROM groups')->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addMember(int $groupId, int $userId): void
    {
        $stmt = $this->pdo->prepare('INSERT OR IGNORE INTO group_members(group_id, user_id) VALUES (:group_id, :user_id)');
        $stmt->execute(['group_id' => $groupId, 'user_id' => $userId]);
    }
}
