<?php
require_once __DIR__ . '/includes/functions.php';

/* nobody is logged in - send them to the login page */
if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dolphin CRM</title>
    <link href="css/styles.css" type="text/css" rel="stylesheet">

    <!-- app.js loads the pages - it has to come before the other scripts -->
    <script src="js/app.js" defer></script>

    <!-- each person adds the script for their own pages below this line -->
    <script src="js/users.js" defer></script>
    <script src="js/dashboard.js" defer></script>
    <script src="js/new_contact.js" defer></script>

    <!--contact details page: assigned to me, switch type and notes features-->
    <script src="js/contact_view.js" defer></script>
</head>
<body>

    <header class="topbar">
        <span class="logo">&#128044; Dolphin CRM</span>

        <!-- name of who is logged in - htmlspecialchars so it shows as plain text -->
        <span><?= htmlspecialchars($_SESSION['name'] ?? ''); ?></span>
    </header>

    <div class="layout">

        <!-- data-page is the name of the file in pages/ that app.js loads -->
        <!-- e.g. data-page="home" loads pages/home.php -->
        <nav class="sidebar">
            <ul>
                <li><a href="#" data-page="home">Home</a></li>
                <li><a href="#" data-page="new_contact">New Contact</a></li>

                <!-- only an Admin can see the list of users -->
                <?php if (is_admin()): ?>
                <li><a href="#" data-page="users">Users</a></li>
                <?php endif; ?>

                <!-- normal link because logout.php redirects to the login page -->
                <li class="logout"><a href="logout.php">Logout</a></li>
            </ul>
        </nav>

        <!-- every page gets loaded in here without refreshing -->
        <main id="content"></main>

    </div>

</body>
</html>
