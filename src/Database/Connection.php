<?php
namespace ChatApp\Database;

use PDO;
use PDOException;

class Connection
{
    private static ?PDO $instance = null;

    public static function get(): PDO
    {
        if (self::$instance === null) {
            $envPath = getenv('CHAT_DB_PATH');
            if ($envPath) {
                $dsn = $envPath === ':memory:' ? 'sqlite::memory:' : 'sqlite:' . $envPath;
            } else {
                $dbDir = __DIR__ . '/../../data';
                if (!is_dir($dbDir)) {
                    mkdir($dbDir, 0755, true);
                }
                $dbPath = $dbDir . '/chat.db';
                $dsn = 'sqlite:' . $dbPath;
            }
            try {
                self::$instance = new PDO($dsn);
                self::$instance->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            } catch (PDOException $e) {
                throw new \RuntimeException('Database connection failed: ' . $e->getMessage());
            }
        }
        return self::$instance;
    }
}
