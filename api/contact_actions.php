<?php
//handles the buttons and note form on contact page.
//POST only
//Answers in the group format { "success": true/false, "message": "...", plus "data" for extra info}
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json');
require_login_json();
date_default_timezone_set('America/Jamaica');

/*sned_json in functions.php cannot carry extra data, so this code adds a "data" section*/
function respond($success, $message, $data = [], $code = 200) {
    http_response_code($code);
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(false, 'Invalid request method.', [], 405);
}

$userId = (int) $_SESSION['user_id'];
$action = $_POST['action'] ?? '';
$contactId = filter_var($_POST['contact_id'] ?? '', FILTER_VALIDATE_INT);

if (!$contactId || $contactId < 1) {
    respond(false, 'Invalid contact ID.', [], 400);
}

/*mkes sure the contact exists and see what type it currently is*/
$stmt = $conn->prepare("SELECT id, type FROM contacts WHERE id = :id");
$stmt->execute(['id' => $contactId]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contact) {
    respond(false, 'Contact not found.', [], 400);
}

/*the contact's updated_at as test, to show on the page after any changes*/
function get_updated_at($conn, $contactId) {
    $stmt = $conn->prepare("SELECT updated_at FROM contacts WHERE id = :id");
    $stmt->execute(['id' => $contactId]);
    return date('F j, Y', strtotime($stmt->fetchColumn()));
}

/*full name of the logged in user*/
function get_user_name($conn, $userId) {
    $stmt = $conn->prepare("SELECT CONCAT(firstname, ' ', lastname) FROM users WHERE id = :id");
    $stmt->execute(['id' => $userId]);
    return $stmt->fetchColumn();
}

try {
    if ($action === 'assign_to_me') {
        $stmt = $conn->prepare("UPDATE contacts SET assigned_to = :uid, updated_at = NOW() WHERE id = :id");
        $stmt->execute(['uid' => $userId, 'id' => $contactId]);

        respond(true, 'Contact assigned to you.', [
            'assigned_to_name' => get_user_name($conn, $userId),
            'updated_at' => get_updated_at($conn, $contactId)
        ]);
    }
    else if ($action === 'switch_type') {
        /*flip whatever is saved in the database, no what the browser think is is*/
        $newType = ($contact['type'] === 'Sales Lead') ? 'Support' : 'Sales Lead';
        $stmt = $conn->prepare("UPDATE contacts SET type = :type, updated_at = NOW() WHERE id = :id");
        $stmt->execute(['type' => $newType, 'id' => $contactId]);

        respond(true, 'Contact switched to ' . $newType . '.', [
            'type' => $newType,
            'updated_at' => get_updated_at($conn, $contactId)
        ]);
    }
    else if ($action === 'add_note') {
        /*clean_input trims and removes tags. It is escaped again when displayed*/
        /* only trim the note - strip_tags would delete text after a < e.g. "under <500" */
        /* it is still safe because h() and textContent escape it when it is shown */
        $comment = trim($_POST['comment'] ?? '');
        if (empty($comment)) {
            respond(false, 'Please enter a note before saving.', [], 422);
        }
        if (mb_strlen($comment) > 2000) {
            respond(false, 'The note is too long (2000 characters at most can be entered.', [], 422);
        }

        /*save the note and bump updated_at together - both work or neither does*/
        $conn->beginTransaction();
        $stmt = $conn->prepare("INSERT INTO notes (contact_id, comment, created_by, created_at) VALUES (:contact_id, :comment, :created_by, NOW())");
        $stmt->execute([
            'contact_id' => $contactId,
            'comment' => $comment,
            'created_by' => $userId
        ]);

        $stmt = $conn->prepare("UPDATE contacts SET updated_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $contactId]);
        $conn->commit();

        respond(true, 'Note added successfully.', [
            'comment' => $comment,
            'author' => get_user_name($conn, $userId),
            'created_at' => date('F j, Y \a\t g:ia'),
            'updated_at' => get_updated_at($conn, $contactId)
        ]);
    }
    
    respond(false, 'Unknown action.', [], 400);

} 

catch (PDOException $e) {
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }
    respond(false, 'Something went wrong. Please try again.', [], 500);
}