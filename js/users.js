/* make sure pageScripts exists even if this file runs before app.js */
window.pageScripts = window.pageScripts || {};

/* runs after pages/new_user.php is loaded by app.js */
window.pageScripts.new_user = function () {

    /* the new user form */
    const form = document.getElementById("new-user-form");

    /* the div where the success or error message goes */
    const messageDiv = document.getElementById("form-message");

    /* same password rule as add_user.php - number, lowercase, capital, 8+ characters */
    /* this is just to tell the user sooner - php still checks it */
    const passwordRule = /^(?=.*[0-9])(?=.*[a-z])(?=.*[A-Z]).{8,}$/;

    /* runs when the save button is clicked */
    form.addEventListener("submit", function (event) {

        /* stop the page from reloading */
        event.preventDefault();

        /* check nothing was left empty */
        if (form.firstname.value.trim() === "" || form.lastname.value.trim() === "" ||
            form.email.value.trim() === "" || form.password.value === "") {
            showMessage(messageDiv, "Please fill in all the fields.", false);
            return;
        }

        /* check the password before sending */
        if (!passwordRule.test(form.password.value)) {
            showMessage(messageDiv, "Password must be at least 8 characters and have a number, a lowercase letter and a capital letter.", false);
            return;
        }

        /* ajax request to add_user.php - postForm is in app.js */
        postForm("api/add_user.php", form)
            .then(function (data) {

                /* show what php said - green if it worked, red if not */
                showMessage(messageDiv, data.message, data.success);

                /* clear the form so another user can be added */
                if (data.success) {
                    form.reset();
                }
            })
            .catch(function (error) {

                /* show a message if the request didn't work */
                showMessage(messageDiv, "There was a problem adding the user.", false);
                console.log(error);
            });
    });
};
