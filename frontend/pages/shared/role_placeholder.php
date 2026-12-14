<?php
require_once __DIR__ . '/../../../backend/config/session.php';
require_once __DIR__ . '/../../../backend/config/config.php';

if (!isLoggedIn()) 
{
    header('Location: ' . LOGIN_URL);
    exit();
}

$isForbidden = ($_SESSION['role_name'] ?? '') !== $requiredRole;
if ($isForbidden) 
{
    http_response_code(403);
    $pageTitle = 'Forbidden Action';
} 
else 
{
    $pageTitle = $placeholderTitle;
}

$pageStyles = ['styles.css', 'dashboard.css'];
$pageScripts = ['main.js'];

require __DIR__ . '/header.php';
?>
<main class="dashboard-shell">
    <?php if ($isForbidden): ?>
        <section class="dashboard-message" role="alert">

            <p class="eyebrow">Access denied</p>
            <h1>Forbidden Action</h1>
            <p>This page is only available to <?= htmlspecialchars($requiredRole, ENT_QUOTES, 'UTF-8') ?> accounts.</p>
            <a class="dashboard-back-link" href="<?= DASHBOARD_URL ?>">Back to dashboard</a>

        </section>
    <?php else: ?>
        <section class="dashboard-message">

            <p class="eyebrow"><?= htmlspecialchars($requiredRole, ENT_QUOTES, 'UTF-8') ?> area</p>
            <h1><?= htmlspecialchars($placeholderTitle, ENT_QUOTES, 'UTF-8') ?></h1>
            <p>This page is under implementation...</p>
            <a class="dashboard-back-link" href="<?= DASHBOARD_URL ?>">Back to dashboard</a>
            
        </section>
    <?php endif; ?>
</main>
<?php require __DIR__ . '/footer.php'; ?>
