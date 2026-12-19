<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

/* only an Admin can add users */
require_admin_json();

/* only accept the form being sent with POST */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    send_json(false, 'Invalid request.');
}

/* get the fields from the form and clean them */
$firstname = clean_input($_POST['firstname'] ?? '');
$lastname = clean_input($_POST['lastname'] ?? '');
$email = clean_input($_POST['email'] ?? '');
$role = clean_input($_POST['role'] ?? '');

/* don't clean the password - it gets hashed so tags or spaces in it can't hurt anything */
$password = $_POST['password'] ?? '';

/* collect every problem so the user sees them all at once */
$errors = [];

if ($firstname === '' || $lastname === '' || $email === '' || $password === '') {
    send_json(false, 'Please fill in all the fields.');
}

/* names can only have letters, spaces, hyphens and apostrophes e.g. Mary-Ann O'Neil */
if (!preg_match("/^[a-zA-Z' -]{1,50}$/", $firstname) || !preg_match("/^[a-zA-Z' -]{1,50}$/", $lastname)) {
    $errors[] = 'Names can only have letters, spaces, hyphens and apostrophes.';
}

/* filter_var checks the email looks like a real email */
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}

/* password regex - (?=.*[0-9]) needs a number, (?=.*[a-z]) a lowercase letter */
/* (?=.*[A-Z]) a capital letter and .{8,} at least 8 characters */
if (!preg_match('/^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z]).{8,}$/', $password)) {
    $errors[] = 'Password must be at least 8 characters and have a number, a lowercase letter and a capital letter.';
}

/* role can only be one of these two */
if (!in_array($role, ['Admin', 'Member'], true)) {
    $errors[] = 'Please choose a valid role.';
}

if (count($errors) > 0) {
    send_json(false, implode(' ', $errors));
}

/* make sure the email isn't already being used */
$stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
$stmt->execute(['email' => $email]);

if ($stmt->fetch()) {
    send_json(false, 'A user with that email already exists.');
}

/* hash the password - never store the real password */
$hashed = password_hash($password, PASSWORD_DEFAULT);

/* add the user - NOW() sets created_at to the current date and time */
$stmt = $conn->prepare("INSERT INTO users (firstname, lastname, password, email, role, created_at)
                        VALUES (:firstname, :lastname, :password, :email, :role, NOW())");

$stmt->execute([
    'firstname' => $firstname,
    'lastname' => $lastname,
    'password' => $hashed,
    'email' => $email,
    'role' => $role
]);

send_json(true, 'User added successfully.');
