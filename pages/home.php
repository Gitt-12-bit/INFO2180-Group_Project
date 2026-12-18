<?php
/* The Dashboard / Home page that app.js loads into the main area */
/* the contacts table is filled in by js/dashboard.js (pageScripts.home) */
require_once __DIR__ . '/../includes/functions.php';

/* stops the page loading if nobody is logged in - app.js sends them to the login screen */
require_login();
?>
<div class="page-header">
    <h1>Dashboard</h1>

    <!-- data-page makes app.js load pages/new_contact.php -->
    <a href="#" class="btn btn-primary" data-page="new_contact">+ Add Contact</a>
</div>

<div class="card">

    <!-- the filter links - dashboard.js listens for clicks on these -->
    <div class="filters">
        <strong>Filter By:</strong>
        <a href="#" class="filter active" data-filter="all">All</a>
        <a href="#" class="filter" data-filter="sales">Sales Leads</a>
        <a href="#" class="filter" data-filter="support">Support</a>
        <a href="#" class="filter" data-filter="mine">Assigned to me</a>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Company</th>
                <th>Type</th>
                <th></th>
            </tr>
        </thead>
        <tbody id="contacts-body"></tbody>
    </table>

    <!-- "Loading..." / "No contacts found." goes here -->
    <div id="contacts-message"></div>
</div>