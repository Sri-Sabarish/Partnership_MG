<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
$base = getAppBasePath();
$userName = getUserName();
$userRole = getUserRole();
$roleBadgeClass = 'bg-secondary';
if ($userRole === 'admin') {
    $roleBadgeClass = 'bg-danger';
} elseif ($userRole === 'reseller') {
    $roleBadgeClass = 'bg-purple text-white';
} else {
    $roleBadgeClass = 'bg-primary';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PartnerShip Portal</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .bg-purple {
            background-color: #6f42c1 !important;
        }
        .sidebar-wrapper {
            min-height: 100vh;
            background-color: #1e293b;
        }
        .sidebar-wrapper .nav-link {
            color: #94a3b8;
            padding: 0.75rem 1.25rem;
            font-weight: 500;
            border-radius: 0.5rem;
            margin: 0.2rem 0.75rem;
            transition: all 0.2s ease-in-out;
        }
        .sidebar-wrapper .nav-link:hover, .sidebar-wrapper .nav-link.active {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3 shadow-sm border-bottom border-secondary">
    <div class="container-fluid">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= $base ?>/index.php">
            <i class="bi bi-diagram-3-fill text-primary fs-4"></i> PartnerShip
        </a>

        <div class="d-flex align-items-center gap-3 ms-auto">
            <?php if (isLoggedIn()): ?>
                <span class="badge <?= $roleBadgeClass ?> px-2 py-1 text-uppercase fw-semibold" style="font-size: 0.75rem;">
                    <?= htmlspecialchars($userRole) ?>
                </span>
                <span class="text-light small fw-medium d-none d-sm-inline">
                    <i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($userName) ?>
                </span>
                <a href="<?= $base ?>/auth/logout.php" class="btn btn-sm btn-outline-light rounded-2">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </a>
            <?php else: ?>
                <a href="<?= $base ?>/auth/login.php" class="btn btn-sm btn-primary rounded-2">
                    Login
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>