<?php
//Contact details page. Loaded by app.js
//Returns an HTML fragment that app.js puts inside <main id="content">.
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';
//401 error causes app.js to send user back to login screen.
require_login();
date_default_timezone_set('America/Jamaica');
//shortcut so everything printed is escaped.
function h($v) {return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');}

// the contact id comes from ?id=5 - make sure it is a real whole number
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1){
    http_response_code(400);
    exit('<p class="message error">Invalid contact.</p>');
}

//get the contact plus the names of who created it and who they are assigned to
$stmt = $conn->prepare(
    "SELECT c.*,
            CONCAT(cb.firstname, ' ', cb.lastname) AS created_by_name,
            CONCAT(a.firstname, ' ', a.lastname) AS assigned_to_name
        FROM contacts c
        LEFT JOIN users cb ON cb.id = c.created_by
        LEFT JOIN users a ON a.id = c.assigned_to
    WHERE c.id = :id"
);
$stmt->execute(['id' => $id]);
$contact = $stmt->fetch(PDO::FETCH_ASSOC);

//gives 400 error since app.js shows "page not built yet" for a 404 error code
if (!$contact){
    http_response_code(400);
    exit('<p class="message error">Contact not found.</p>');
}

//gets the notes for the contact with the name of who wrote each one
$nStmt = $conn->prepare(
    "SELECT n.comment, n.created_at, CONCAT(u.firstname, ' ', u.lastname) AS author
        FROM notes n
        LEFT JOIN users u ON u.id = n.created_by
        WHERE n.contact_id = :id
        ORDER BY n.created_at ASC, n.id ASC"
);
$nStmt->execute(['id' => $id]);
$notes = $nStmt->fetchAll(PDO::FETCH_ASSOC);

//the switch button offers the opposite of the current type
$isSalesLead = ($contact['type'] === 'Sales Lead');
$switchLabel = $isSalesLead ? 'Switch to Support' : 'Switch to Sales Lead';
$switchClass = $isSalesLead ? 'btn-support' : 'btn-sales';
?>

<section id="contact-details" data-contact-id="<?= (int)$contact['id']; ?>">

    <div class="page-header contact-header">
        <div>
            <h1><?= h($contact['title']) ?> <?= h($contact['firstname']); ?> <?= h($contact['lastname']); ?></h1>
            <p class="hint">Created on <?= h(date('F j, Y', strtotime($contact['created_at']))); ?> by <?= h($contact['created_by_name'] ?? 'Unknown'); ?></p>
            <p class="hint">Updated on <span id="contact-updated"><?= h(date('F j, Y', strtotime($contact['updated_at']))); ?></span></p>
        </div>

        <div class="contact-actions">
            <button type="button" class="btn btn-assign" id="btn-assign">Assign to me</button>
            <button type="button" class="btn <?= $switchClass; ?>" id="btn-switch"><?= h($switchLabel); ?></button>
        </div>
    </div>

    <!--success/error messages from buttons and note form go in this section-->
    <div id="contact-message"></div>

    <div class="card">
        <div class="contact-info">
            <div><span class="info-label">Email</span><span><?= h($contact['email']) ?></span></div>
            <div><span class="info-label">Telephone</span><span><?= h($contact['telephone']) ?></span></div>
            <div><span class="info-label">Company</span><span><?= h($contact['company']) ?></span></div>
            <div><span class="info-label">Type</span><span id="contact-type"><?= h($contact['type']) ?></span></div>
            <div><span class="info-label">Assigned To</span><span id="contact-assigned"><?= h($contact['assigned_to_name'] ?? 'Unassigned') ?></span></div>
        </div>
    </div> 

    <div class="card notes-card">
        <h2>Notes</h2>

        <div id="notes-list">
            <?php foreach ($notes as $note): ?>
                <div class="note">
                    <strong><?= h($note['author'] ?? 'Unknown'); ?></strong>
                    <p><?= h($note['comment']); ?></p>
                    <span class="hint"><?= h(date('F j, Y \a\t g:ia', strtotime($note['created_at']))); ?></span>
                </div>
            <?php endforeach; ?>
        </div>

        <p class="hint" id="no-notes" <?= $notes ? 'style="display:none;"' : '' ?>>No notes yet.</p>

        <div class="note-form">
            <label for="note-comment">Add a note about <?= h($contact['firstname']); ?></label>
            <textarea id="note-comment" rows="4" maxlength="2000" placeholder="Enter details here"></textarea>
            <div class="form-actions">
                <button type="button" class="btn btn-primary" id="btn-add-note">Add Note</button>
            </div>
        </div>
    </div>
    
</section>