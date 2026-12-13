<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/config/config.php';

// Page requires logged in user to function
if (!isLoggedIn()) 
{
    header('Location: ' . LOGIN_URL);
    exit();
}

$pageTitle = htmlspecialchars($_SESSION['username']) . '\'s - Dashboard'; // Title includes username
$pageStyles = ['styles.css', 'dashboard.css'];
$pageScripts = ['main.js', 'dashboard.js'];

require __DIR__ . '/shared/header.php'; //'/frontend/pages/shared/header.php';
?>
    <main>
        
    </main>
<?php require __DIR__ . '/shared/footer.php'; ?>