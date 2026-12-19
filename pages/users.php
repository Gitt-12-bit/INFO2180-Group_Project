<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

/* only an Admin can see the list of users */
require_admin();

/* get every user - the password is left out because the page doesn't need it */
$stmt = $conn->query("SELECT firstname, lastname, email, role, created_at FROM users ORDER BY created_at");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="page-header">
    <h1>Users</h1>

    <!-- data-page makes app.js load the new user form -->
    <a href="#" class="btn btn-primary" data-page="new_user">+ Add User</a>
</div>

<div class="card">
    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Created</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <!-- one row for each user - htmlspecialchars turns things like < > into safe text -->
            <!-- date() shows created_at like 2026-12-17 14:30 -->
            <tr>
                <td><strong><?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?></strong></td>
                <td><?= htmlspecialchars($user['email']); ?></td>
                <td><?= htmlspecialchars($user['role']); ?></td>
                <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($user['created_at']))); ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
