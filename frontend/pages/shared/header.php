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
            
            <?php if (isLoggedIn()): ?>
                <a href="<?= DASHBOARD_URL ?>">Dashboard</a>
                
                <span></span>

                <a href="<?= LOGOUT_URL ?>">Logout</a>
            <?php else: ?>
                <a href="<?= LOGIN_URL ?>">Login</a>

                <a href="<?= REGISTER_URL ?>">Register</a>
            <?php endif; ?>
        </header>