document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("registration-form");
    const errorBox = document.getElementById("client-error");

    if (!form || !errorBox) return;

    form.noValidate = true;
    const messages = window.NOISIS_VALIDATION || {};

    form.addEventListener("submit", (event) => {
        const username = form.elements["username"].value.trim();
        const email = form.elements["email"].value.trim();
        const password = form.elements["password"].value;
        const role = form.elements["role"].value;
        const registrationCode =
            form.elements["registration_code"].value.trim();

        let error = "";

        if (username.length === 0 ||
            Array.from(username).length > 50) {
            error = messages.username || "Το username πρέπει να έχει 1-50 χαρακτήρες.";
        } else if (
            email.length > 255 ||
            !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)
        ) {
            error = messages.email || "Συμπλήρωσε ένα έγκυρο email.";
        } else if (Array.from(password).length < 15) {
            error = messages.password || "Το password πρέπει να έχει τουλάχιστον 15 χαρακτήρες.";
        } else if (role !== "member" && role !== "librarian") {
            error = messages.role || "Επίλεξε έναν έγκυρο ρόλο.";
        } else if (registrationCode === "") {
            error = messages.code || "Συμπλήρωσε τον κωδικό εγγραφής.";
        }

        if (error !== "") {
            event.preventDefault();
            errorBox.textContent = error;
        } else {
            errorBox.textContent = "";
        }
    });

    form.addEventListener("input", () => {
        errorBox.textContent = "";
    });
});
