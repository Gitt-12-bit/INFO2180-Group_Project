/* other script files put a function in here that runs after their page loads */
/* e.g. pageScripts.home = function () { ... } runs after pages/home.php loads */
/* the || {} part means it doesn't matter which script runs first */
window.pageScripts = window.pageScripts || {};

/* loads pages/<page>.php into the main area without refreshing */
/* params is optional - e.g. loadPage("contact", "id=5") loads pages/contact.php?id=5 */
function loadPage(page, params) {

    /* the main area where the page goes */
    const content = document.getElementById("content");

    /* URLSearchParams makes the extra part of the url safe e.g. "id=5" */
    const query = new URLSearchParams(params || "").toString();

    /* encodeURIComponent makes the page name safe to put in the url */
    let url = "pages/" + encodeURIComponent(page) + ".php";
    if (query !== "") {
        url += "?" + query;
    }

    /* remember if the page loaded properly so we only run its script when it did */
    let loadedOk = false;

    /* ajax request for the page */
    fetch(url)
        .then(function (response) {

            /* 401 means the session ended - go back to the login screen */
            if (response.status === 401) {
                window.location.href = "login.php";
                return null;
            }

            /* 404 means nobody has made that file yet */
            if (response.status === 404) {
                return '<p class="message error">This page has not been built yet.</p>';
            }

            loadedOk = response.ok;

            /* php sends back html so read it as text */
            return response.text();
        })
        .then(function (html) {

            /* we went to the login page so there is nothing to show */
            if (html === null) {
                return;
            }

            /* put the html from php inside the main area */
            content.innerHTML = html;
            setActiveLink(page);

            /* run the page's own script if it has one */
            if (loadedOk && typeof window.pageScripts[page] === "function") {
                window.pageScripts[page](params);
            }
        })
        .catch(function (error) {

            /* show a message if the request didn't work */
            content.innerHTML = '<p class="message error">There was a problem loading the page.</p>';
            console.log(error);
        });
}

/* highlight the sidebar link for the page we are on */
function setActiveLink(page) {
    const links = document.querySelectorAll(".sidebar a[data-page]");

    links.forEach(function (link) {
        if (link.dataset.page === page) {
            link.classList.add("active");
        } else {
            link.classList.remove("active");
        }
    });
}

/* shows a success or error message in a div */
/* textContent so whatever php sent back is shown as plain text */
function showMessage(element, text, success) {
    element.textContent = text;
    element.className = "message " + (success ? "success" : "error");
}

/* sends a form to a php file with fetch and gives back the json */
/* e.g. postForm("api/add_user.php", form).then(function (data) { ... }) */
function postForm(url, form) {
    return fetch(url, { method: "POST", body: new FormData(form) })
        .then(function (response) {

            /* 401 means the session ended - go back to the login screen */
            if (response.status === 401) {
                window.location.href = "login.php";
            }

            /* php sends back json e.g. { "success": true, "message": "..." } */
            return response.json();
        });
}

/* wait for the page to load - the scripts are in the head */
window.addEventListener("DOMContentLoaded", function () {

    /* one click listener for the whole page instead of one per link */
    /* this means links added later (e.g. View links in a table) work too */
    document.addEventListener("click", function (event) {

        /* closest finds the link even if something inside it was clicked */
        const link = event.target.closest("[data-page]");

        if (!link) {
            return;
        }

        /* stop the browser from following the link */
        event.preventDefault();

        /* data-params is optional e.g. data-params="id=5" */
        loadPage(link.dataset.page, link.dataset.params);
    });

    /* show the dashboard first after logging in */
    loadPage("home");
});
