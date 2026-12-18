/* Runs after app.js has loaded pages/new_contact.php into the main area */
/* app.js calls window.pageScripts.new_contact() because the page name is "new_contact" */
window.pageScripts = window.pageScripts || {};

window.pageScripts.new_contact = function () {

    const form = document.getElementById("new-contact-form");
    const message = document.getElementById("contact-message");

    /* runs when the Save button is clicked */
    form.addEventListener("submit", function (event) {

        /* stop the page from reloading */
        event.preventDefault();

        /* postForm is in app.js - sends the form with fetch and gives back the json */
        postForm("api/contact_create.php", form)
            .then(function (data) {

                if (data.success) {
                    showMessage(message, data.message, true);
                    form.reset();
                    return;
                }

                /* the server sends a list of problems in data.errors - show them one per line */
                if (data.errors && data.errors.length > 0) {
                    message.className = "message error";
                    message.textContent = "";

                    const list = document.createElement("ul");
                    data.errors.forEach(function (error) {
                        const item = document.createElement("li");
                        item.textContent = error;
                        list.appendChild(item);
                    });
                    message.appendChild(list);
                    return;
                }

                showMessage(message, data.message, false);
            })
            .catch(function (error) {
                showMessage(message, "There was a problem saving the contact. Please try again.", false);
                console.log(error);
            });
    });
};