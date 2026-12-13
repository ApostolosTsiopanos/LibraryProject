<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/config/config.php';

// Prevent login page from loading if user is already logged in
if (isLoggedIn())
{
    header('Location: ' . HOME_URL);
    exit();
}

$pageTitle = 'Library - Registration';
$pageStyles = ['styles.css', 'register.css'];
$pageScripts = ['main.js', 'register.js'];

require __DIR__ . '/shared/header.php';
?>
    <main>
        <div class="welcome-container">
            <p class="eyebrow">Join the community</p>
            <h1>Your next chapter starts here.</h1>
            <p class="muted">Create an account and make yourself at home.</p>
        </div>

        <div id="registration-container">
            <form id="registration-form" method="post" action="../../backend/account/registration_handler.php">
                
                <label for="emailField">Email addres</label>
                <input id="emailField" name="email" type="email" required>

                <label for="userField">Username</label>
                <input id="userField" name="username" type="text" required>

                <label for="passField">Password</label>
                <input id="passField" name="password" type="password" required>

                <!-- Dropdown for role selection (Embedded in HTML code) -->
                <label for="roleSelect">Role</label>
                <select id="roleSelect" name="registrationRole" required>

                    <option value="">Select a role</option>
                    <option value="Librarian">Librarian</option>
                    <option value="Member">Member</option>
                        
                </select>

                <label for="codeField">Registration Code</label>
                <input id="codeField" name="registrationCode" type="text" required>
                    
                <input type="submit" value="Register">

            </form>

            <p class="login">Already have an account? <a href="<?= LOGIN_URL ?>">Login</a></p>
        </div>
    </main>
<?php require __DIR__ . '/shared/footer.php'; ?>