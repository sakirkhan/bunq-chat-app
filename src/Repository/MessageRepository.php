<?php
namespace ChatApp\Repository;

use ChatApp\Database\Connection;
use PDO;

class MessageRepository
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Connection::get();
    }

    public function create(int $groupId, int $userId, string $content): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO messages(group_id, user_id, content) VALUES (:group_id, :user_id, :content)');
        $stmt->execute(['group_id' => $groupId, 'user_id' => $userId, 'content' => $content]);
        return (int)$this->pdo->lastInsertId();
    }

    public function listByGroup(int $groupId): array
    {
        $stmt = $this->pdo->prepare('SELECT m.*, u.username FROM messages m JOIN users u ON u.id = m.user_id WHERE m.group_id = :group_id ORDER BY m.created_at ASC');
        $stmt->execute(['group_id' => $groupId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listByGroupAfterId(int $groupId, int $afterId): array
    {
        $stmt = $this->pdo->prepare('SELECT m.*, u.username FROM messages m JOIN users u ON u.id = m.user_id WHERE m.group_id = :group_id AND m.id > :after_id ORDER BY m.created_at ASC');
        $stmt->execute(['group_id' => $groupId, 'after_id' => $afterId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listByGroupAfterTime(int $groupId, string $afterTime): array
    {
        $stmt = $this->pdo->prepare('SELECT m.*, u.username FROM messages m JOIN users u ON u.id = m.user_id WHERE m.group_id = :group_id AND m.created_at > :after_time ORDER BY m.created_at ASC');
        $stmt->execute(['group_id' => $groupId, 'after_time' => $afterTime]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function get(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT m.*, u.username FROM messages m JOIN users u ON u.id = m.user_id WHERE m.id = :id');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }
}
