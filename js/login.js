/* wait for the page to load so the form exists */
window.addEventListener("DOMContentLoaded", function () {

    /* the login form */
    const form = document.getElementById("login-form");

    /* the div where error messages go */
    const messageDiv = document.getElementById("login-message");

    /* runs when the login button is clicked */
    form.addEventListener("submit", function (event) {

        /* stop the page from reloading */
        event.preventDefault();

        /* check the fields aren't empty before asking the server */
        if (form.email.value.trim() === "" || form.password.value === "") {
            messageDiv.textContent = "Please enter your email and password.";
            messageDiv.className = "message error";
            return;
        }

        /* ajax request to login.php - FormData grabs everything in the form */
        fetch("api/login.php", { method: "POST", body: new FormData(form) })
            .then(function (response) {

                /* php sends back json e.g. { "success": true, "message": "..." } */
                return response.json();
            })
            .then(function (data) {

                if (data.success) {
                    /* logged in - go to the dashboard */
                    window.location.href = "index.php";
                } else {
                    /* textContent so the message is shown as plain text */
                    messageDiv.textContent = data.message;
                    messageDiv.className = "message error";
                }
            })
            .catch(function (error) {

                /* show a message if the request didn't work */
                messageDiv.textContent = "There was a problem logging in. Please try again.";
                messageDiv.className = "message error";
                console.log(error);
            });
    });

});
