<?php
/**
 * MySQL connection + table setup for Lab 3 AJAX username check (Q13).
 * Default XAMPP MySQL credentials: host 127.0.0.1, user root, empty password.
 */
function db3(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = '127.0.0.1';
    $user = 'root';
    $pass = '';
    $database = 'scripting_lab3';

    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$database}`");
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        username VARCHAR(60) NOT NULL UNIQUE,
        email VARCHAR(120) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    if ((int)$pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('INSERT INTO users (name, username, email) VALUES (?, ?, ?)');
        foreach ([
            ['Rupesh Karki', 'rupesh_karki', 'rupesh@example.com'],
            ['Sita Sharma', 'sita_sharma', 'sita@example.com'],
            ['Ram Thapa', 'ram_thapa', 'ram@example.com'],
            ['Admin User', 'admin', 'admin@example.com'],
        ] as $row) {
            $stmt->execute($row);
        }
    }

    return $pdo;
}
