<?php
// index.php - Central Role Router

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/includes/auth.php';

// Route user to appropriate role dashboard or login page
redirectBasedOnRole();
