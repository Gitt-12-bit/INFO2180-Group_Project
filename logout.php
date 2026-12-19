<?php
require_once __DIR__ . '/includes/functions.php';

/* empty the session then destroy it so the user is fully logged out */
$_SESSION = [];
session_destroy();

/* send them back to the login screen */
header('Location: login.php');
exit;
