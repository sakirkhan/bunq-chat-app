<?php
require __DIR__ . '/../vendor/autoload.php';

use ChatApp\Database\Connection;

$pdo = Connection::get();

$queries = [
    'CREATE TABLE IF NOT EXISTS users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT UNIQUE NOT NULL)',
    'CREATE TABLE IF NOT EXISTS groups (id INTEGER PRIMARY KEY AUTOINCREMENT, name TEXT NOT NULL)',
    'CREATE TABLE IF NOT EXISTS group_members (user_id INTEGER, group_id INTEGER, PRIMARY KEY (user_id, group_id))',
    'CREATE TABLE IF NOT EXISTS messages (id INTEGER PRIMARY KEY AUTOINCREMENT, group_id INTEGER, user_id INTEGER, content TEXT NOT NULL, created_at DATETIME DEFAULT CURRENT_TIMESTAMP)'
];

foreach ($queries as $sql) {
    $pdo->exec($sql);
}

echo "Migrations executed successfully\n";
