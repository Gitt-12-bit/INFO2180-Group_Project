# INFO2180 Group Project - Dolphin CRM

## Setup (XAMPP)

1. Put this folder in `C:\xampp\htdocs\`
2. Start Apache and MySQL in the XAMPP Control Panel
3. In phpMyAdmin, go to Import and import `schema.sql` (it creates the `dolphin_crm` database)
4. Go to `http://localhost/INFO2180-Group_Project/login.php`
5. Log in with `admin@project2.com` / `password123`

If your MySQL user isn't `root` with no password, change it in `includes/db.php`.

## Folder layout

| Folder / file | What goes in it |
|---|---|
| `index.php` | The layout after logging in (top bar, sidebar, `#content`) |
| `pages/` | HTML pieces that get loaded into `#content` - e.g. `pages/home.php` |
| `api/` | PHP that forms are sent to - always answers in JSON |
| `js/` | One script per person - `app.js` is shared |
| `includes/db.php` | Gives you `$conn` (PDO) |
| `includes/functions.php` | Starts the session and has the helper functions |
| `css/styles.css` | Shared styles |

## What we agreed on

- Table and column names exactly as in the brief
- Session: `$_SESSION['user_id']`, `$_SESSION['role']` (`Admin` or `Member`) and `$_SESSION['name']`
- AJAX with `fetch`
- API response: `{ "success": true, "message": "..." }` - use `send_json(true, '...')`
- Prepared statements for anything with user input, `htmlspecialchars()` when displaying it
- One Git branch each

## How to add your own page

1. Make `pages/<name>.php` and put `require_login();` at the top (after including `functions.php`)
2. Link to it with `data-page` - it works anywhere, even inside a table you loaded:
   ```html
   <a href="#" data-page="contact" data-params="id=5">View</a>
   ```
   or from JavaScript: `loadPage("contact", "id=5");` (then `$_GET['id']` in PHP)
3. If the page needs JavaScript, add it to `pageScripts` in your own js file:
   ```js
   window.pageScripts = window.pageScripts || {};
   window.pageScripts.contact = function (params) {
       /* runs after pages/contact_details.php has loaded */
   };
   ```
   and add your script to `index.php` under the comment in the head
4. Send forms with `postForm("api/your_file.php", form)` and show the result with
   `showMessage(div, data.message, data.success)` (both are in `app.js`)
5. In `api/` files put `require_login_json();` at the top and clean inputs with `clean_input()`

## Page names the sidebar already uses

| Sidebar link | File | Who |
|---|---|---|
| Home | `pages/home.php` | Azaria Da Silva |
| New Contact | `pages/new_contact.php` | Azaria Da Silva |
| (View link) | `pages/contact_details.php?id=...` | Aaron Gittens |
| Users | `pages/users.php` | DeJhon Blake |
| + Add User | `pages/new_user.php` | DeJhon Blake |

## Useful CSS classes

`page-header`, `card`, `form-grid`, `form-group`, `form-actions`, `btn btn-primary`,
`data-table`, `message success`, `message error`, `hint`
