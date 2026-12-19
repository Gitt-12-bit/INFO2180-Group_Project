<?php
require_once __DIR__ . '/../includes/functions.php';

/* only an Admin can add users */
require_admin();
?>
<div class="page-header">
    <h1>New User</h1>
</div>

<div class="card">
    <!-- users.js sends this form with fetch so the page doesn't refresh -->
    <form id="new-user-form" novalidate>
        <div class="form-grid">

            <div class="form-group">
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" placeholder="Jane" required>
            </div>

            <div class="form-group">
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname" placeholder="Doe" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="something@example.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <p class="hint">At least 8 characters with a number, a lowercase letter and a capital letter.</p>
            </div>

            <div class="form-group">
                <label for="role">Role</label>
                <select id="role" name="role">
                    <option value="Member">Member</option>
                    <option value="Admin">Admin</option>
                </select>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>
    </form>

    <!-- success or error message goes here -->
    <div id="form-message"></div>
</div>
