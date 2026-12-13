<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/config/config.php';

// Prevent login page from loading if user is already logged in
if (isLoggedIn())
{
    header('Location: ' . HOME_URL);
    exit();
}

$isAuthPage = true;
$pageTitle = "Library - Login";
$pageStyles = ['styles.css', 'login.css'];
$pageScripts = ['main.js', 'login.js'];

require __DIR__ . '/shared/header.php'; //'/frontend/pages/shared/header.php';
?>
    <main>
        <!-- Text Container -->
        <div class="welcome-container">
            <p class="eyebrow">Member access</p>
            <h1>Welcome back, reader.</h1>
            <p class="muted">Sign in to pick up right where you left off.</p>
        </div>
        
        <!-- Form Container -->
        <div id="login-container" class="auth">
            <form id="login-form" method="post" action="../../backend/account/login_handler.php">
                
                <label for="emailField">Email address</label>
                <input id="emailField" name="email" type="email" placeholder="Enter your email"> <!-- TODO: Change to email -->

                <label for="passField">Password</label>
                <input id="passField" name="password" type="password" placeholder="Enter your password">

                <input id="submitButton" type="submit" value="Login">

            </form>

            <p class="signup">New to The Christmas Library? <a href="<?= REGISTER_URL ?>">Create an account</a></p>
        </div>
    </main>
<?php require __DIR__ . '/shared/footer.php'; ?>