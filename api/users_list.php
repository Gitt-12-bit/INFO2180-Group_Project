<?php
// Returns users (id + full name) for the "Assigned To" dropdown.
// Requires includes/db.php (from part A) to define $pdo (a PDO connection).

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

try {
    $stmt = $pdo->query("SELECT id, firstname, lastname FROM users ORDER BY firstname, lastname");
    echo json_encode(['success' => true, 'users' => $stmt->fetchAll(PDO::FETCH_ASSOC)]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not load users.']);
}
