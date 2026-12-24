<?php
/**
 * AJAX login backend for Q10. Returns JSON response.
 */
header('Content-Type: application/json; charset=utf-8');

$users = [
    'admin' => 'Admin@123',
    'student' => 'Student@123',
];

$userid = trim((string)($_POST['userid'] ?? ''));
$password = (string)($_POST['password'] ?? '');

if ($userid === '' || $password === '') {
    echo json_encode([
        'success' => false,
        'message' => 'User ID and password are required. Please try again.',
    ]);
    exit;
}

if (isset($users[$userid]) && $users[$userid] === $password) {
    echo json_encode([
        'success' => true,
        'userid' => $userid,
        'message' => 'Welcome, ' . $userid . '! Login successful.',
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid user ID or password. Please try again.',
    ]);
}
