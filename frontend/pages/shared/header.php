<?php
// -- Include Libraries -- //
require_once __DIR__ . '/../../../backend/config/session.php';
require_once __DIR__ . '/../../../backend/config/config.php';

// Default variables in case nothing is declared
$pageTitle ??= 'Library';
$pageStyles ??= [];
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- Title is based on provided variable or defaults to Library -->
        <title><?=  htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>

        <!-- Page specific styling files (can be 0 or multiple) -->
        <?php foreach ($pageStyles as $style): ?>
            <link rel="stylesheet" href="<?= BASE_URL ?>frontend/css/<?= $style  ?>">
        <?php endforeach; ?>
    </head>

    <body>
        <header>
            <a href="<?=  HOME_URL ?>">Home</a>
            
            <nav class="user-navbar">
                <?php if (isLoggedIn()): ?>
                    <a href="<?= DASHBOARD_URL ?>">Dashboard</a>
                    
                    <div class="user-menu">
                        <button class="user-menu-button" type="button" aria-expanded="false">
                            <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.8" />
                                <path d="M5 20c.5-3.5 3.2-5.5 7-5.5s6.5 2 7 5.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                            <span><?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?></span>
                        </button>
                        
                        <div id="user-menu-panel" class="user-menu-panel" hidden>
                            <a href="<?= LOGOUT_URL ?>">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?= LOGIN_URL ?>">Login</a>

                    <a href="<?= REGISTER_URL ?>">Register</a>
                <?php endif; ?>
            </nav>
        </header>
