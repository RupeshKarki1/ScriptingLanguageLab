<?php
/**
 * AJAX username availability checker for Q13.
 */
require_once __DIR__ . '/db.php';
header('Content-Type: application/json; charset=utf-8');

$username = trim((string)($_GET['username'] ?? ''));

if ($username === '') {
    echo json_encode(['username' => '', 'available' => false, 'message' => 'Please type a username.']);
    exit;
}

try {
    $pdo = db3();
    $stmt = $pdo->prepare('SELECT id, username FROM users WHERE username = ? LIMIT 1');
    $stmt->execute([$username]);
    $existing = $stmt->fetch();

    if ($existing) {
        echo json_encode([
            'username' => $username,
            'available' => false,
            'message' => 'Username "' . $username . '" is already taken in the users table.',
        ]);
    } else {
        echo json_encode([
            'username' => $username,
            'available' => true,
            'message' => 'Username "' . $username . '" is available. You can use it.',
        ]);
    }
} catch (Throwable $e) {
    echo json_encode([
        'username' => $username,
        'available' => false,
        'message' => 'Database error: ' . $e->getMessage(),
    ]);
}
