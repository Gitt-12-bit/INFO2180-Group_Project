<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

/* only accept the form being sent with POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Invalid request.');
}

/* get the email and take out anything that can't be in an email */
$email = filter_var(clean_input($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);

/* don't clean the password - it has to be checked exactly as it was typed */
$password = $_POST['password'] ?? '';

if ($email === '' || $password === '') {
    send_json(false, 'Please enter your email and password.');
}

/* find the user with that email - prepare keeps it safe from sql injection */
$stmt = $conn->prepare("SELECT id, firstname, lastname, password, role FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

/* password_verify checks what was typed against the hash in the database */
/* same message for a wrong email or wrong password so nobody can tell which emails exist */
if (!$user || !password_verify($password, $user['password'])) {
    send_json(false, 'Incorrect email or password.');
}

/* new session id after logging in so an old one can't be reused */
session_regenerate_id(true);

/* save who is logged in - the group agreed on user_id and role */
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['name'] = $user['firstname'] . ' ' . $user['lastname'];

send_json(true, 'Login successful.');
