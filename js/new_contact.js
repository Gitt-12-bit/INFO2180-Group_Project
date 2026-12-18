// New Contact form.
// Call loadNewContact() from the shared page loader (part A) to render into #content.
// Uses escapeHtml() from dashboard.js.

function loadNewContact() {
  const content = document.getElementById('content');
  content.innerHTML = `
    <h1>New Contact</h1>
    <div class="card">
      <div id="contact-feedback"></div>
      <form id="new-contact-form" novalidate>
        <label>Title
          <select name="title">
            <option>Mr</option><option>Mrs</option><option>Ms</option>
            <option>Dr</option><option>Prof</option>
          </select>
        </label>
        <div class="form-row">
          <label>First Name <input type="text" name="firstname" placeholder="Jane" required></label>
          <label>Last Name <input type="text" name="lastname" placeholder="Doe" required></label>
        </div>
        <div class="form-row">
          <label>Email <input type="email" name="email" placeholder="something@example.com" required></label>
          <label>Telephone <input type="tel" name="telephone" required></label>
        </div>
        <div class="form-row">
          <label>Company <input type="text" name="company" required></label>
          <label>Type
            <select name="type">
              <option>Sales Lead</option>
              <option>Support</option>
            </select>
          </label>
        </div>
        <label>Assigned To
          <select name="assigned_to" id="assigned-to"></select>
        </label>
        <button type="submit" class="btn btn-primary">Save</button>
      </form>
    </div>
  `;

  loadAssignableUsers();
  document.getElementById('new-contact-form').addEventListener('submit', submitNewContact);
}

function loadAssignableUsers() {
  const select = document.getElementById('assigned-to');
  fetch('api/users_list.php')
    .then(response => response.json())
    .then(data => {
      if (!data.success) {
        select.innerHTML = '<option value="">Could not load users</option>';
        return;
      }
      select.innerHTML = data.users
        .map(u => `<option value="${Number(u.id)}">${escapeHtml(u.firstname + ' ' + u.lastname)}</option>`)
        .join('');
    })
    .catch(() => {
      select.innerHTML = '<option value="">Could not load users</option>';
    });
}

function submitNewContact(event) {
  event.preventDefault();
  const form = event.target;
  const feedback = document.getElementById('contact-feedback');

  fetch('api/contact_create.php', {
    method: 'POST',
    body: new FormData(form)
  })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        feedback.innerHTML = `<div class="alert alert-success">${escapeHtml(data.message)}</div>`;
        form.reset();
      } else {
        const errors = data.errors || [data.message || 'Something went wrong.'];
        feedback.innerHTML = '<div class="alert alert-error"><ul>' +
          errors.map(e => `<li>${escapeHtml(e)}</li>`).join('') + '</ul></div>';
      }
    })
    .catch(() => {
      feedback.innerHTML = '<div class="alert alert-error">Network error. Please try again.</div>';
    });
}
