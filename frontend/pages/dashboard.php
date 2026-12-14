<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/config/config.php';

// Page requires logged in user to function
if (!isLoggedIn()) 
{
    header('Location: ' . LOGIN_URL);
    exit();
}

$pageTitle = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') . '\'s - Dashboard'; // Title includes username
$pageStyles = ['styles.css', 'dashboard.css'];
$pageScripts = ['main.js'];

$roleMenus = [
    'Member' => [
        'title' => 'Member dashboard',
        'description' => 'Explore the library and keep track of your activity.',
        'pages' => [
            ['title' => 'Browse books', 'description' => 'Search the library catalogue.', 'url' => BASE_URL . 'frontend/pages/member/catalog.php'],
            ['title' => 'My loans', 'description' => 'View your borrowed books.', 'url' => BASE_URL . 'frontend/pages/member/loans.php'],
            ['title' => 'My reservations', 'description' => 'View your book reservations.', 'url' => BASE_URL . 'frontend/pages/member/reservations.php'],
        ],
    ],
    'Librarian' => [
        'title' => 'Librarian dashboard',
        'description' => 'Choose a library area to manage.',
        'pages' => [
            ['title' => 'Manage books', 'description' => 'Maintain the library catalogue.', 'url' => BASE_URL . 'frontend/pages/librarian/books.php'],
            ['title' => 'Manage loans', 'description' => 'Review active and past loans.', 'url' => BASE_URL . 'frontend/pages/librarian/loans.php'],
            ['title' => 'Manage reservations', 'description' => 'Review member reservations.', 'url' => BASE_URL . 'frontend/pages/librarian/reservations.php'],
        ],
    ],
];

$roleName = $_SESSION['role_name'] ?? '';
$roleMenu = $roleMenus[$roleName] ?? null;
if ($roleMenu === null) {
    http_response_code(403);
    $pageTitle = 'Forbidden Action';
}

require __DIR__ . '/shared/header.php';
?>
    <main class="dashboard-shell">
        <?php if ($roleMenu === null): ?>
            <section class="dashboard-message" role="alert">

                <p class="eyebrow">Access denied</p>
                <h1>Forbidden Action</h1>
                <p>Your account does not have a supported role for this dashboard.</p>

            </section>
        <?php else: ?>
            <section class="dashboard-heading">

                <p class="eyebrow"><?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?> area</p>
                <h1><?= htmlspecialchars($roleMenu['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p>Welcome, <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?>. <?= htmlspecialchars($roleMenu['description'], ENT_QUOTES, 'UTF-8') ?></p>

            </section>

            <nav class="dashboard-grid" aria-label="<?= htmlspecialchars($roleName, ENT_QUOTES, 'UTF-8') ?> menu">
                <?php foreach ($roleMenu['pages'] as $page): ?>
                    <a class="dashboard-card" href="<?= htmlspecialchars($page['url'], ENT_QUOTES, 'UTF-8') ?>">

                        <span class="dashboard-card_title"><?= htmlspecialchars($page['title'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="dashboard-card_description"><?= htmlspecialchars($page['description'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="dashboard-card_link">Open page <span aria-hidden="true">→</span></span>

                    </a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
    </main>
<?php require __DIR__ . '/shared/footer.php'; ?>