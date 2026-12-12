// -- Validate Registration Form -- //
const regForm = document.getElementById("registration-form");

regForm.addEventListener("submit", (event) => {

    // Form-Vars to validate
    const email = regForm.elements.emailField.value.trim();
    const user = regForm.elements.userField.value.trim();
    const password = regForm.elements.passField.value;
    const regRole = regForm.elements.roleSelect.value;
    const regCode = regForm.elements.codeField.value.trim();

    let error = "";

    // Validate data exists and meets basic criteria
    if (!email.includes("@")) {
        error = "Please enter a valid email address.";
    }
    else if (user.length < 3 ){
        error = "Username must be at least 3 characters long.";
    }
    else if (password.length < 8 ){
        error = "Password must be at least 8 characters long.";
    }
    else if (String(regRole).length === 0) {
        error = "Please select a role.";
    }
    else if (regCode === null || String(regCode).length < 8) {
        error = "Please enter the registration code.";
    }

    if (error !== "") {
        event.preventDefault();
        alert(error);
    }
});