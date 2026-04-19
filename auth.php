<?php
// -----------------------------------------------
// ScrewX — Auth Helpers
// -----------------------------------------------

// Start session once
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if a user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Redirect to login if not logged in
function require_login() {
    if (!is_logged_in()) {
        $current = urlencode($_SERVER['REQUEST_URI'] ?? '');
        header("Location: login.php?redirect=" . $current);
        exit();
    }
}

// Redirect to dashboard if already logged in
function redirect_if_logged_in() {
    if (is_logged_in()) {
        header("Location: dashboard.php");
        exit();
    }
}

// Return current user data from session (or null)
function get_user() {
    if (is_logged_in()) {
        return [
            'id'       => $_SESSION['user_id'],
            'username' => $_SESSION['username'],
            'email'    => $_SESSION['email'],
        ];
    }
    return null;
}
?>
