<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/auth.php';
$base = getAppBasePath();
$userRole = getUserRole();
$currentScript = $_SERVER['SCRIPT_NAME'] ?? '';
?>

<div class="sidebar-wrapper p-3">
    <div class="px-3 py-2 border-bottom border-secondary mb-3">
        <h6 class="text-uppercase text-muted fw-bold mb-0" style="letter-spacing: 1px; font-size: 0.75rem;">
            <?= ucfirst(htmlspecialchars($userRole)) ?> Portal
        </h6>
    </div>

    <ul class="nav flex-column">

        <?php if ($userRole === 'admin'): ?>
            <li class="nav-item">
                <a href="<?= $base ?>/admin/dashboard.php" class="nav-link <?= strpos($currentScript, '/admin/dashboard.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Admin Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/admin/resellers/index.php" class="nav-link <?= strpos($currentScript, '/admin/resellers/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-shop me-2"></i> Resellers Management
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/admin/products/index.php" class="nav-link <?= strpos($currentScript, '/admin/products/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-box-seam me-2"></i> Manage Products
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/admin/payments/pending.php" class="nav-link <?= strpos($currentScript, '/admin/payments/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-credit-card me-2"></i> Payment Requests
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/admin/profile.php" class="nav-link <?= strpos($currentScript, '/admin/profile.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-person-gear me-2"></i> Profile & Settings
                </a>
            </li>

        <?php elseif ($userRole === 'reseller'): ?>
            <li class="nav-item">
                <a href="<?= $base ?>/reseller/dashboard.php" class="nav-link <?= strpos($currentScript, '/reseller/dashboard.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> Reseller Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/reseller/customers/index.php" class="nav-link <?= strpos($currentScript, '/reseller/customers/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-people me-2"></i> My Customers
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/reseller/commissions/index.php" class="nav-link <?= strpos($currentScript, '/reseller/commissions/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-cash-stack me-2"></i> Commissions
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/reseller/profile.php" class="nav-link <?= strpos($currentScript, '/reseller/profile.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-person me-2"></i> My Profile
                </a>
            </li>

        <?php else: ?>
            <li class="nav-item">
                <a href="<?= $base ?>/user/dashboard.php" class="nav-link <?= strpos($currentScript, '/user/dashboard.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-speedometer2 me-2"></i> My Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/user/products/index.php" class="nav-link <?= strpos($currentScript, '/user/products/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-shop me-2"></i> Software Store
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/user/payments/status.php" class="nav-link <?= strpos($currentScript, '/user/payments/') !== false ? 'active' : '' ?>">
                    <i class="bi bi-receipt me-2"></i> My Payments & Proofs
                </a>
            </li>
            <li class="nav-item">
                <a href="<?= $base ?>/user/profile.php" class="nav-link <?= strpos($currentScript, '/user/profile.php') !== false ? 'active' : '' ?>">
                    <i class="bi bi-person me-2"></i> Profile
                </a>
            </li>
        <?php endif; ?>

        <hr class="border-secondary my-3">

        <li class="nav-item">
            <a href="<?= $base ?>/auth/logout.php" class="nav-link text-danger">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </li>
    </ul>
</div>