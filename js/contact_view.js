window.pageScripts = window.pageScripts || {};
window.pageScripts.contact_details = function() {
    const details = document.getElementById("contact-details");

    /*if the page didn't load a contact, so there is nothing to set up*/
    if (details === null){
        return;
    }

    const contactId = details.dataset.contactId;
    const message = document.getElementById("contact-message");
    const assignButton = document.getElementById("btn-assign");
    const switchButton = document.getElementById("btn-switch");
    const addNoteButton = document.getElementById("btn-add-note");
    const noteField = document.getElementById("note-comment");

    /*sends an action to api/contact_actions.php with fetch and gives back the json*/
    function sendAction(action, extra) {
        const body = new FormData();
        body.append("action", action);
        body.append("contact_id", contactId);

        if (extra) {
            Object.keys(extra).forEach(function (key) {
                body.append(key, extra[key]);
            });
        }

        return fetch("api/contact_actions.php", {method: "POST", body: body}).then(function (response) {
            /*401 for session ended - go back to login screen */
            if (response.status === 401) {
                window.location.href = "login.php";
            }
            return response.json();
        });
    }

    /*controls the "Updated on" message at the top of the page*/
    function setUpdated(data) {
        if (data.updated_at) {
            document.getElementById("contact-updated").textContent = data.updated_at;
        }
    }

    /*after switching, show the type and offer the opposite switch*/
    function showType(type) {
        const isSales = (type === "Sales Lead");
        document.getElementById("contact-type").textContent = type;
        switchButton.textContent = isSales ? "Switch to Support" : "Switch to Sales Lead";
        switchButton.classList.toggle("btn-support", isSales);
        switchButton.classList.toggle("btn-sales", !isSales);
    }

    /*adds a note to the bottom of the list. textContent is used so that it shows as plain text.*/
    function addNoteToList(note) {
        const box = document.createElement("div");
        box.className = "note";

        const author = document.createElement("strong");
        author.textContent = note.author;

        const comment = document.createElement("p");
        comment.textContent = note.comment;

        const date = document.createElement("span");
        date.className = "hint";
        date.textContent = note.created_at;

        box.appendChild(author);
        box.appendChild(comment);
        box.appendChild(date);
        document.getElementById("notes-list").appendChild(box);
        document.getElementById("no-notes").style.display = "none";
    }

    /*runs a request while the button is switched off so it cannot be double clicked.*/
    function run(button, request, onSuccess) {
        button.disabled = true;

        request()
            .then(function (data) {
                showMessage(message, data.message, data.success);
                if (data.success) {
                    onSuccess(data.data);
                }
            })
            .catch(function (error) {
                showMessage(message, "There was a problem with the request. Please try again.", false);
                console.log(error);
            })
            .then(function(){
                button.disabled = false;
            });
    }

    assignButton.addEventListener("click", function (){
        run(assignButton, function () { return sendAction("assign_to_me"); }, function (data) {
            document.getElementById("contact-assigned").textContent = data.assigned_to_name;
            setUpdated(data);
        });
    });

    switchButton.addEventListener("click", function () {
        run(switchButton, function () { return sendAction("switch_type"); }, function (data) {
            showType(data.type);
            setUpdated(data);
        });
    });

    addNoteButton.addEventListener("click", function () {
        const comment = noteField.value.trim();

        /*check before asking the server. php also checks again*/
        if (comment === "") {
            showMessage(message, "Please enter a note before saving.", false);
            return;
        }

        run(addNoteButton, function () { return sendAction("add_note", {comment: comment});}, function(data) {
            addNoteToList(data);
            setUpdated(data);
            noteField.value = "";
        });
    });
};