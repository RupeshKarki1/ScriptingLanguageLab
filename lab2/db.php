<?php
/**
 * MySQL connection + table setup for Lab 2 (Q29, Q30, Q31).
 * Default XAMPP MySQL credentials: host 127.0.0.1, user root, empty password.
 */
function db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = '127.0.0.1';
    $user = 'root';
    $pass = '';
    $database = 'scripting_lab2';

    $pdo = new PDO("mysql:host={$host};charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `{$database}`");
    ensure_lab2_tables($pdo);
    return $pdo;
}

function ensure_lab2_tables(PDO $pdo): void
{
    // Q29: registered users
    $pdo->exec("CREATE TABLE IF NOT EXISTS registered_users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        username VARCHAR(50) NOT NULL,
        email VARCHAR(120) NOT NULL,
        dob DATE NOT NULL,
        phone VARCHAR(20) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Q30: records table
    $pdo->exec("CREATE TABLE IF NOT EXISTS records (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        `rank` VARCHAR(60) NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Active',
        image VARCHAR(255) DEFAULT NULL,
        created_by VARCHAR(60) NOT NULL DEFAULT 'admin',
        updated_by VARCHAR(60) NOT NULL DEFAULT 'admin',
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Q31: courses table
    $pdo->exec("CREATE TABLE IF NOT EXISTS courses (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(120) NOT NULL,
        duration VARCHAR(60) NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Active',
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Q31: students table with foreign key course_id -> courses.id
    $pdo->exec("CREATE TABLE IF NOT EXISTS students (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        course_id INT NOT NULL,
        fee DECIMAL(10,2) NOT NULL DEFAULT 0,
        rollno VARCHAR(30) NOT NULL,
        phone VARCHAR(20) NOT NULL,
        address VARCHAR(255) NOT NULL,
        dob DATE NOT NULL,
        status VARCHAR(20) NOT NULL DEFAULT 'Active',
        created_at DATETIME NOT NULL,
        updated_at DATETIME NOT NULL,
        UNIQUE KEY uq_students_rollno (rollno),
        CONSTRAINT fk_students_course FOREIGN KEY (course_id) REFERENCES courses(id)
            ON DELETE RESTRICT ON UPDATE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    // Seed sample data once
    $now = date('Y-m-d H:i:s');

    if ((int)$pdo->query('SELECT COUNT(*) FROM records')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('INSERT INTO records (name, `rank`, status, image, created_by, updated_by, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ([
            ['Rupesh Karki', 'Captain', 'Active', 'admin', 'admin'],
            ['Sita Sharma', 'Lieutenant', 'Active', 'admin', 'admin'],
            ['Ram Thapa', 'Officer', 'Inactive', 'admin', 'admin'],
        ] as $row) {
            $stmt->execute([$row[0], $row[1], $row[2], null, $row[3], $row[4], $now, $now]);
        }
    }

    if ((int)$pdo->query('SELECT COUNT(*) FROM courses')->fetchColumn() === 0) {
        $stmt = $pdo->prepare('INSERT INTO courses (title, duration, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?)');
        foreach ([
            ['BCA', '4 Years', 'Active'],
            ['BCS', '4 Years', 'Active'],
            ['BIT', '4 Years', 'Active'],
        ] as $row) {
            $stmt->execute([$row[0], $row[1], $row[2], $now, $now]);
        }
    }

    if ((int)$pdo->query('SELECT COUNT(*) FROM students')->fetchColumn() === 0) {
        $courseIds = $pdo->query('SELECT id FROM courses ORDER BY id')->fetchAll(PDO::FETCH_COLUMN);
        if ($courseIds) {
            $stmt = $pdo->prepare('INSERT INTO students (name, course_id, fee, rollno, phone, address, dob, status, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
            $seed = [
                ['Rupesh Karki', $courseIds[0], 85000, 'BCA-001', '9812345678', 'Kathmandu', '2005-05-15', 'Active'],
                ['Sita Sharma', $courseIds[1], 80000, 'BCS-002', '9845678901', 'Lalitpur', '2005-08-21', 'Active'],
                ['Ram Thapa', $courseIds[2], 78000, 'BIT-003', '9801234567', 'Bhaktapur', '2004-11-10', 'Inactive'],
            ];
            foreach ($seed as $row) {
                $stmt->execute([$row[0], $row[1], $row[2], $row[3], $row[4], $row[5], $row[6], $row[7], $now, $now]);
            }
        }
    }
}
