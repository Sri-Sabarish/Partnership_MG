<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../includes/auth.php';

$role = getUserRole();
$isLogged = isLoggedIn();
$base = getAppBasePath();

$dashboardUrl = $base . '/auth/login.php';
if ($isLogged) {
    if ($role === 'admin') {
        $dashboardUrl = $base . '/admin/dashboard.php';
    } elseif ($role === 'reseller') {
        $dashboardUrl = $base . '/reseller/dashboard.php';
    } else {
        $dashboardUrl = $base . '/user/dashboard.php';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Access Denied - PartnerShip</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
        }
        .card-custom {
            border-radius: 1rem;
            max-width: 500px;
            width: 100%;
        }
    </style>
</head>
<body>

<div class="card card-custom bg-white p-4 p-md-5 shadow-sm text-center">
    <div class="text-danger mb-3">
        <i class="bi bi-shield-lock-fill display-1"></i>
    </div>
    <h3 class="fw-bold text-dark mb-2">Access Denied</h3>
    <p class="text-muted mb-4">You do not have permission to view this page. You are currently logged in as <strong><?= ucfirst(htmlspecialchars($role)) ?></strong>.</p>

    <div class="d-grid gap-2">
        <a href="<?= $dashboardUrl ?>" class="btn btn-primary rounded-3 py-2 fw-semibold">
            <i class="bi bi-speedometer2 me-1"></i> Go to Your Dashboard
        </a>
        <a href="<?= $base ?>/auth/logout.php" class="btn btn-outline-secondary rounded-3 py-2">
            <i class="bi bi-box-arrow-right me-1"></i> Sign Out
        </a>
    </div>
</div>

</body>
</html>
