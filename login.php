<?php
require_once __DIR__ . '/includes/functions.php';

/* already logged in - no need to see the login page again */
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | Dolphin CRM</title>
    <link href="css/styles.css" type="text/css" rel="stylesheet">
    <script src="js/login.js" defer></script>
</head>
<body class="login-page">

    <header class="topbar">
        <span class="logo">&#128044; Dolphin CRM</span>
    </header>

    <main class="login-box">
        <h1>Login</h1>

        <!-- the form is sent with fetch in login.js so the page doesn't refresh -->
        <form id="login-form" novalidate>
            <input type="email" name="email" placeholder="Email address" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" class="btn btn-primary btn-full">Login</button>
        </form>

        <!-- error messages from the login show up here -->
        <div id="login-message"></div>
    </main>

    <footer class="login-footer">Copyright &copy; 2026 Dolphin CRM</footer>

</body>
</html>
