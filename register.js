document.addEventListener("DOMContentLoaded", () => {
    const daySelect = document.getElementById("birthday_day");
    for (let d = 1; d <= 31; d++) {
        const option = document.createElement("option");
        option.value = d;
        option.textContent = d;
        daySelect.appendChild(option);
    }

    const params = new URLSearchParams(window.location.search);
    const errorBox = document.getElementById("form-error");
    if (params.has("error")) {
        const errorType = params.get("error");
        const messages = {
            email_taken: "That email is already registered.",
            password_mismatch: "Passwords do not match.",
            empty_fields: "Please fill out all required fields.",
            server_error: "Something went wrong. Please try again."
        };
        errorBox.textContent = messages[errorType] || "Registration failed.";
        errorBox.style.display = "block";
    }

    const form = document.getElementById("register-form");
    form.addEventListener("submit", (e) => {
        const pass = document.getElementById("password").value;
        const confirmPass = document.getElementById("confirm_password").value;

        if (pass !== confirmPass) {
            e.preventDefault(); // Stop form from submitting
            errorBox.textContent = "Passwords do not match.";
            errorBox.style.display = "block";
        }
    });
});