// Dashboard / Home screen.
// Call loadDashboard() from the shared page loader (part A) to render into #content.
// "View" links call loadContactDetails(id) from part C if it exists.

function escapeHtml(text) {
  const div = document.createElement('div');
  div.textContent = text == null ? '' : String(text);
  return div.innerHTML;
}

function loadDashboard() {
  const content = document.getElementById('content');
  content.innerHTML = `
    <div class="page-header">
      <h1>Dashboard</h1>
      <button id="add-contact-btn" class="btn btn-primary">+ Add Contact</button>
    </div>
    <div class="card">
      <div class="filters">
        <strong>Filter By:</strong>
        <a href="#" class="filter active" data-filter="all">All</a>
        <a href="#" class="filter" data-filter="sales">Sales Leads</a>
        <a href="#" class="filter" data-filter="support">Support</a>
        <a href="#" class="filter" data-filter="mine">Assigned to me</a>
      </div>
      <div id="contacts-message"></div>
      <table class="contacts-table">
        <thead>
          <tr><th>Name</th><th>Email</th><th>Company</th><th>Type</th><th></th></tr>
        </thead>
        <tbody id="contacts-body"></tbody>
      </table>
    </div>
  `;

  document.getElementById('add-contact-btn').addEventListener('click', loadNewContact);

  document.querySelectorAll('.filter').forEach(link => {
    link.addEventListener('click', event => {
      event.preventDefault();
      document.querySelectorAll('.filter').forEach(l => l.classList.remove('active'));
      link.classList.add('active');
      fetchContacts(link.dataset.filter);
    });
  });

  fetchContacts('all');
}

function fetchContacts(filter) {
  const body = document.getElementById('contacts-body');
  const message = document.getElementById('contacts-message');
  message.textContent = 'Loading...';

  fetch('api/contacts_list.php?filter=' + encodeURIComponent(filter))
    .then(response => response.json())
    .then(data => {
      if (!data.success) {
        message.textContent = data.message || 'Could not load contacts.';
        body.innerHTML = '';
        return;
      }
      message.textContent = data.contacts.length ? '' : 'No contacts found.';
      body.innerHTML = data.contacts.map(renderContactRow).join('');

      body.querySelectorAll('.view-link').forEach(link => {
        link.addEventListener('click', event => {
          event.preventDefault();
          if (typeof loadContactDetails === 'function') {
            loadContactDetails(link.dataset.id);
          }
        });
      });
    })
    .catch(() => {
      message.textContent = 'Network error. Please try again.';
    });
}

function renderContactRow(c) {
  const typeClass = c.type === 'Sales Lead' ? 'badge-sales' : 'badge-support';
  const fullName = `${c.title} ${c.firstname} ${c.lastname}`;
  return `
    <tr>
      <td><a href="#" class="view-link" data-id="${Number(c.id)}"><strong>${escapeHtml(fullName)}</strong></a></td>
      <td>${escapeHtml(c.email)}</td>
      <td>${escapeHtml(c.company)}</td>
      <td><span class="badge ${typeClass}">${escapeHtml(c.type.toUpperCase())}</span></td>
      <td><a href="#" class="view-link" data-id="${Number(c.id)}">View</a></td>
    </tr>
  `;
}
