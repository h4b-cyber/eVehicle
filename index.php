<?php
/**
 * Main Entry Point - Magerwa Vehicle Tracking System
 */

session_start();

// If already logged in, redirect to dashboard
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard/dashboard.php');
    exit();
}

// Otherwise, redirect to login
header('Location: auth/login.php');
exit();
