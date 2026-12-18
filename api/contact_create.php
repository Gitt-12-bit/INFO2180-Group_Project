<?php
// Creates a new contact from a POSTed form.
// Requires includes/db.php (from part A) to define $pdo (a PDO connection).

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'errors' => ['You must be logged in.']]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'errors' => ['Invalid request method.']]);
    exit;
}

require_once __DIR__ . '/../includes/db.php';

// Sanitize: trim and strip tags. Output is escaped again when displayed.
function clean($value) {
    return trim(strip_tags((string) $value));
}

$title      = clean($_POST['title'] ?? '');
$firstname  = clean($_POST['firstname'] ?? '');
$lastname   = clean($_POST['lastname'] ?? '');
$email      = clean($_POST['email'] ?? '');
$telephone  = clean($_POST['telephone'] ?? '');
$company    = clean($_POST['company'] ?? '');
$type       = clean($_POST['type'] ?? '');
$assignedTo = filter_var($_POST['assigned_to'] ?? '', FILTER_VALIDATE_INT);

$errors = [];

$allowedTitles = ['Mr', 'Mrs', 'Ms', 'Dr', 'Prof'];
if (!in_array($title, $allowedTitles, true)) {
    $errors[] = 'Please choose a valid title.';
}

$namePattern = "/^[\p{L}][\p{L}\s'\-\.]{0,49}$/u";
if (!preg_match($namePattern, $firstname)) {
    $errors[] = 'First name is required and may only contain letters, spaces, hyphens and apostrophes.';
}
if (!preg_match($namePattern, $lastname)) {
    $errors[] = 'Last name is required and may only contain letters, spaces, hyphens and apostrophes.';
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) {
    $errors[] = 'Please enter a valid email address.';
}

if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $telephone)) {
    $errors[] = 'Please enter a valid telephone number (7-20 digits, may include + - ( ) and spaces).';
}

if ($company === '' || strlen($company) > 100) {
    $errors[] = 'Company is required (max 100 characters).';
}

$allowedTypes = ['Sales Lead', 'Support'];
if (!in_array($type, $allowedTypes, true)) {
    $errors[] = 'Please choose a valid type.';
}

if ($assignedTo === false || $assignedTo === null) {
    $errors[] = 'Please choose a user to assign this contact to.';
} else {
    $check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE id = :id");
    $check->execute([':id' => $assignedTo]);
    if ((int) $check->fetchColumn() === 0) {
        $errors[] = 'The selected user does not exist.';
    }
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
}

try {
    $stmt = $pdo->prepare(
        "INSERT INTO contacts
            (title, firstname, lastname, email, telephone, company, type,
             assigned_to, created_by, created_at, updated_at)
         VALUES
            (:title, :firstname, :lastname, :email, :telephone, :company, :type,
             :assigned_to, :created_by, NOW(), NOW())"
    );
    $stmt->execute([
        ':title'       => $title,
        ':firstname'   => $firstname,
        ':lastname'    => $lastname,
        ':email'       => $email,
        ':telephone'   => $telephone,
        ':company'     => $company,
        ':type'        => $type,
        ':assigned_to' => $assignedTo,
        ':created_by'  => (int) $_SESSION['user_id'],
    ]);

    echo json_encode([
        'success' => true,
        'message' => 'Contact added successfully.',
        'id'      => (int) $pdo->lastInsertId(),
    ]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'errors' => ['Could not save the contact. Please try again.']]);
}
