<?php
/* start the session here so every file that includes this can use $_SESSION */
/* the check stops php from complaining if the session was already started */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* true if someone is logged in - login saves their id in the session */
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

/* true if the logged in user is an Admin */
function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'Admin';
}

/* send the response format the group agreed on back to javascript and stop */
/* e.g. { "success": true, "message": "User added successfully." } */
function send_json($success, $message) {
    header('Content-Type: application/json');
    echo json_encode(['success' => $success, 'message' => $message]);
    exit;
}

/* trim the extra spaces and take out any html tags someone typed in */
/* ?? '' means a missing field is treated as an empty string */
function clean_input($value) {
    return trim(strip_tags($value ?? ''));
}

/* put this at the top of files in pages/ - stops the page loading if nobody is logged in */
/* 401 tells app.js to send the user back to the login screen */
function require_login() {
    if (!is_logged_in()) {
        http_response_code(401);
        exit('Please log in.');
    }
}

/* same as require_login but the user must also be an Admin */
function require_admin() {
    require_login();

    if (!is_admin()) {
        http_response_code(403);
        exit('<p class="message error">Only an Admin can view this page.</p>');
    }
}

/* put this at the top of files in api/ - same check but answers in json */
function require_login_json() {
    if (!is_logged_in()) {
        http_response_code(401);
        send_json(false, 'Please log in.');
    }
}

/* api version of require_admin */
function require_admin_json() {
    require_login_json();

    if (!is_admin()) {
        http_response_code(403);
        send_json(false, 'Only an Admin can do this.');
    }
}
