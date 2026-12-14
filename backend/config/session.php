<?php
// Ensure sessions always exist
if (session_status() === PHP_SESSION_NONE)
{
    session_start();
}

// Checks if all required session tokens exist for user to be considered logged in and returns the corresponding response (true/false)
function isLoggedIn(): bool
{
    if (!empty($_SESSION['user_id']) && !empty($_SESSION['role_id']) && !empty($_SESSION['username']))
    {
        return true;
    }
    
    return false;
}