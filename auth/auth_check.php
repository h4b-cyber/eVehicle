<?php
/**
 * Authentication Check
 * Verifies if user is logged in and redirects if not
 */

session_start();

// Check if user is logged in
if (!isset($_SESSION['admin_id'])) {
    header('Location: /auth/login.php');
    exit();
}

// Session timeout (30 minutes of inactivity)
$timeout = 1800; // 30 minutes
if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > $timeout)) {
    session_destroy();
    header('Location: /auth/login.php?timeout=1');
    exit();
}

$_SESSION['last_activity'] = time();
