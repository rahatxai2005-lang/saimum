<?php
session_start();

// Include Laravel bootstrap to access models
require_once __DIR__ . '/../bootstrap/app.php';
require_once __DIR__ . '/includes/security.php';

// Logout from Laravel if needed
try {
    if (class_exists('Illuminate\Support\Facades\Auth')) {
        \Illuminate\Support\Facades\Auth::logout();
    }
} catch (Exception $e) {
    // Ignore errors if Laravel is not available
}

// Log the logout event
if (isset($_SESSION['user_id'])) {
    logSecurityEvent('Admin Logout', "User ID: {$_SESSION['user_id']} logged out");
}

// Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page
header('Location: login.php');
exit;
?>