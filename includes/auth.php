<?php
// includes/auth.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Get base URL path for redirects (e.g. '/partnership' or '')
 */
function getAppBasePath() {
    $script = $_SERVER['SCRIPT_NAME'] ?? '';
    if (preg_match('/^(\/[^\/]+)/', $script, $matches)) {
        $firstDir = $matches[1];
        if (in_array(strtolower($firstDir), ['/admin', '/user', '/reseller', '/auth', '/includes', '/config', '/api'])) {
            return '';
        }
        return $firstDir;
    }
    return '';
}

/**
 * Check if a user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get the current logged-in user's role
 */
function getUserRole() {
    return $_SESSION['user_role'] ?? $_SESSION['role'] ?? 'user';
}

/**
 * Get the current logged-in user's ID
 */
function getUserId() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get the current logged-in user's Name
 */
function getUserName() {
    return $_SESSION['user_name'] ?? $_SESSION['name'] ?? 'User';
}

/**
 * Require login for page access
 */
function requireLogin() {
    if (!isLoggedIn()) {
        $base = getAppBasePath();
        header("Location: " . $base . "/auth/login.php");
        exit();
    }
}

/**
 * Require Admin role
 */
function requireAdmin() {
    requireLogin();
    if (getUserRole() !== 'admin') {
        $base = getAppBasePath();
        header("Location: " . $base . "/auth/access_denied.php");
        exit();
    }
}

/**
 * Require Reseller role
 */
function requireReseller() {
    requireLogin();
    if (getUserRole() !== 'reseller') {
        $base = getAppBasePath();
        header("Location: " . $base . "/auth/access_denied.php");
        exit();
    }
}

/**
 * Require User role
 */
function requireUser() {
    requireLogin();
    if (getUserRole() !== 'user') {
        $base = getAppBasePath();
        header("Location: " . $base . "/auth/access_denied.php");
        exit();
    }
}

/**
 * Redirect logged in user based on role
 */
function redirectBasedOnRole() {
    if (!isLoggedIn()) {
        $base = getAppBasePath();
        header("Location: " . $base . "/auth/login.php");
        exit();
    }

    $base = getAppBasePath();
    $role = getUserRole();

    switch ($role) {
        case 'admin':
            header("Location: " . $base . "/admin/dashboard.php");
            exit();
        case 'reseller':
            header("Location: " . $base . "/reseller/dashboard.php");
            exit();
        case 'user':
        default:
            header("Location: " . $base . "/user/dashboard.php");
            exit();
    }
}