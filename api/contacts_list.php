<?php
// Returns contacts as JSON, optionally filtered.
// GET ?filter=all | sales | support | mine
// Requires includes/db.php (from part A) to define $pdo (a PDO connection).

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

$filter = $_GET['filter'] ?? 'all';

$sql = "SELECT id, title, firstname, lastname, email, company, type
        FROM contacts";
$params = [];

switch ($filter) {
    case 'sales':
        $sql .= " WHERE type = :type";
        $params[':type'] = 'Sales Lead';
        break;
    case 'support':
        $sql .= " WHERE type = :type";
        $params[':type'] = 'Support';
        break;
    case 'mine':
        $sql .= " WHERE assigned_to = :uid";
        $params[':uid'] = (int) $_SESSION['user_id'];
        break;
    case 'all':
    default:
        break;
}

$sql .= " ORDER BY lastname, firstname";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $contacts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['success' => true, 'contacts' => $contacts]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not load contacts.']);
}
