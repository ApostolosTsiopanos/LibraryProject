<?php
require_once __DIR__ . '/../../backend/config/session.php';
require_once __DIR__ . '/../../backend/config/config.php';

session_unset(); // Wipe the session details
session_destroy(); // Destroy the existing session in the server

header("Location: " . HOME_URL); // Redirect to the landing page
exit();