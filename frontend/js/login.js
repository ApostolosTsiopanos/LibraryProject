// -- Validate Login Form -- //
const loginForm = document.getElementById("login-form");

loginForm.addEventListener("submit", (event) => {

    // Form-Vars to validate
    const email = loginForm.elements.emailField.value.trim();
    const password = loginForm.elements.passField.value;

    let error = "";

    // Validate data exists and meets basic criteria
    if (email.contains("@") === false) {
        error = "Email must contain @ symbol!\nPlease enter a valid email address.";
    }
    else if (password.length < 8 ){
        error = "Password must be at least 8 characters long.";
    }

    if (error !== "") {
        event.preventDefault();
        alert(error);
    }
});