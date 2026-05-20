<?php

// Start session only if it has not already been started
if (session_status() === PHP_SESSION_NONE)
    session_start();

// Prevent XSS attacks by converting special characters to HTML entities
function sanitize($data)
{
    return htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
}

// Generate a CSRF token if it does not already exist
function csrf_token()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Validate the CSRF token sent from the form
function check_csrf($token)
{
    return isset($_SESSION['csrf_token']) &&
        hash_equals($_SESSION['csrf_token'], $token);
}

// Check if any user is logged in
function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

// Check if the logged-in user is an admin
function is_admin()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Check if the logged-in user is a normal user
function is_user()
{
    return isset($_SESSION['role']) && $_SESSION['role'] === 'user';
}

// Redirect user to another page and stop further execution
function redirect($url)
{
    header("Location: $url");
    exit();
}
?>