/* Runs after app.js has loaded pages/home.php into the main area */
/* app.js calls window.pageScripts.home() because the page name is "home" */
window.pageScripts = window.pageScripts || {};

window.pageScripts.home = function () {

    const body = document.getElementById("contacts-body");
    const message = document.getElementById("contacts-message");
    const filterLinks = document.querySelectorAll(".filter");

    /* turns text into safe html so a name like <b> shows as plain text */
    function escapeHtml(text) {
        const div = document.createElement("div");
        div.textContent = text == null ? "" : String(text);
        return div.innerHTML;
    }

    /* builds one table row for one contact */
    /* data-page / data-params make app.js load pages/contact_details.php?id=... (part C's page) */
    function buildRow(contact) {
        const fullName = contact.title + " " + contact.firstname + " " + contact.lastname;
        const badgeClass = contact.type === "Sales Lead" ? "badge-sales" : "badge-support";
        const id = Number(contact.id);

        return "<tr>" +
            '<td><a href="#" data-page="contact_details" data-params="id=' + id + '"><strong>' + escapeHtml(fullName) + "</strong></a></td>" +
            "<td>" + escapeHtml(contact.email) + "</td>" +
            "<td>" + escapeHtml(contact.company) + "</td>" +
            '<td><span class="badge ' + badgeClass + '">' + escapeHtml(contact.type.toUpperCase()) + "</span></td>" +
            '<td><a href="#" data-page="contact_details" data-params="id=' + id + '">View</a></td>' +
            "</tr>";
    }

    /* asks api/contacts_list.php for the contacts and fills the table - no page refresh */
    function loadContacts(filter) {
        message.textContent = "Loading...";
        message.className = "";

        fetch("api/contacts_list.php?filter=" + encodeURIComponent(filter))
            .then(function (response) {

                /* 401 means the session ended - go back to the login screen */
                if (response.status === 401) {
                    window.location.href = "login.php";
                    return null;
                }

                return response.json();
            })
            .then(function (data) {

                if (data === null) {
                    return;
                }

                if (!data.success) {
                    body.innerHTML = "";
                    showMessage(message, data.message, false);
                    return;
                }

                body.innerHTML = data.contacts.map(buildRow).join("");

                if (data.contacts.length === 0) {
                    message.textContent = "No contacts found.";
                } else {
                    message.textContent = "";
                }
            })
            .catch(function (error) {
                body.innerHTML = "";
                showMessage(message, "There was a problem loading the contacts.", false);
                console.log(error);
            });
    }

    /* clicking a filter link highlights it and reloads the table */
    filterLinks.forEach(function (link) {
        link.addEventListener("click", function (event) {
            event.preventDefault();

            filterLinks.forEach(function (other) {
                other.classList.remove("active");
            });
            link.classList.add("active");

            loadContacts(link.dataset.filter);
        });
    });

    /* show every contact when the dashboard first opens */
    loadContacts("all");
};