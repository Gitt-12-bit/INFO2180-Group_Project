<?php
/* The New Contact form that app.js loads into the main area */
/* js/new_contact.js (pageScripts.new_contact) sends the form to api/contact_create.php */
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

require_login();

/* every user so the "Assigned To" dropdown can list them */
$stmt = $conn->query("SELECT id, firstname, lastname FROM users ORDER BY firstname, lastname");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="page-header">
    <h1>New Contact</h1>
</div>

<div class="card">
    <form id="new-contact-form" novalidate>
        <div class="form-grid">

            <div class="form-group">
                <label for="title">Title</label>
                <select id="title" name="title">
                    <option value="Mr">Mr</option>
                    <option value="Mrs">Mrs</option>
                    <option value="Ms">Ms</option>
                    <option value="Dr">Dr</option>
                    <option value="Prof">Prof</option>
                </select>
            </div>
            <div></div>

            <div class="form-group">
                <label for="firstname">First Name</label>
                <input type="text" id="firstname" name="firstname" placeholder="Jane" maxlength="50">
            </div>

            <div class="form-group">
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname" placeholder="Doe" maxlength="50">
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="something@example.com" maxlength="100">
            </div>

            <div class="form-group">
                <label for="telephone">Telephone</label>
                <input type="tel" id="telephone" name="telephone" maxlength="20">
            </div>

            <div class="form-group">
                <label for="company">Company</label>
                <input type="text" id="company" name="company" maxlength="100">
            </div>

            <div class="form-group">
                <label for="type">Type</label>
                <select id="type" name="type">
                    <option value="Sales Lead">Sales Lead</option>
                    <option value="Support">Support</option>
                </select>
            </div>

            <div class="form-group">
                <label for="assigned_to">Assigned To</label>
                <select id="assigned_to" name="assigned_to">
                    <?php foreach ($users as $user): ?>
                        <!-- htmlspecialchars so a name with symbols shows as plain text -->
                        <option value="<?= (int) $user['id']; ?>">
                            <?= htmlspecialchars($user['firstname'] . ' ' . $user['lastname']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save</button>
        </div>

        <!-- success or error feedback goes here -->
        <div id="contact-message"></div>
    </form>
</div>