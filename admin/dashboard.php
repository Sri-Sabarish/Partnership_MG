<?php
require_once __DIR__ . '/../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../config/db.php';

// Financial & Metric Calculations from database
$productCount = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$customerCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'user'")->fetchColumn();
$resellerCount = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'reseller'")->fetchColumn();
$pendingOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();

// Platform revenue sum from approved purchases
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM purchases")->fetchColumn();

// Recent orders / activity log
$recentOrders = $pdo->query("SELECT o.*, u.name as customer_name, p.name as product_name 
                             FROM orders o 
                             JOIN users u ON o.user_id = u.id 
                             JOIN products p ON o.product_id = p.id 
                             ORDER BY o.id DESC LIMIT 5")->fetchAll();

include __DIR__ . '/../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold mb-1"><i class="bi bi-shield-lock-fill text-danger me-2"></i>Admin Business Control Panel</h2>
                    <p class="text-muted mb-0">Platform overview, user management, and financial control</p>
                </div>
                <span class="badge bg-danger px-3 py-2 fs-6"><i class="bi bi-shield-check me-1"></i> Central Authority</span>
            </div>

            <!-- Key Metrics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-4">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Platform Revenue</span>
                                <div class="bg-success-subtle text-success rounded-2 p-2"><i class="bi bi-currency-rupee fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0 text-success">₹<?= number_format($totalRevenue, 2) ?></h2>
                            <small class="text-muted">Total approved sales revenue</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Resellers</span>
                                <div class="bg-purple text-purple rounded-2 p-2" style="background-color: #f3e8ff;"><i class="bi bi-shop fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0"><?= $resellerCount ?></h2>
                            <small class="text-muted">Active partners</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Customers</span>
                                <div class="bg-info-subtle text-info rounded-2 p-2"><i class="bi bi-people fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0"><?= $customerCount ?></h2>
                            <small class="text-muted">Total users</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Products</span>
                                <div class="bg-primary-subtle text-primary rounded-2 p-2"><i class="bi bi-box-seam fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0"><?= $productCount ?></h2>
                            <small class="text-muted">Catalog items</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-2">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Pending</span>
                                <div class="bg-warning-subtle text-warning rounded-2 p-2"><i class="bi bi-clock-history fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0 text-warning"><?= $pendingOrders ?></h2>
                            <small class="text-muted">Awaiting review</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Access Bar -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Quick Management Shortcuts</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="resellers/index.php" class="btn btn-outline-purple rounded-3 px-3 py-2"><i class="bi bi-shop me-1"></i> Resellers Management</a>
                    <a href="products/index.php" class="btn btn-outline-primary rounded-3 px-3 py-2"><i class="bi bi-box-seam me-1"></i> Manage Products</a>
                    <a href="payments/pending.php" class="btn btn-outline-warning rounded-3 px-3 py-2"><i class="bi bi-credit-card me-1"></i> Review Payment Requests</a>
                    <a href="profile.php" class="btn btn-outline-secondary rounded-3 px-3 py-2"><i class="bi bi-person-gear me-1"></i> System Profile</a>
                </div>
            </div>

            <!-- Recent System Activity -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0"><i class="bi bi-activity me-2 text-primary"></i>Recent Platform Orders & Payments</h5>
                    <a href="payments/pending.php" class="btn btn-sm btn-outline-primary rounded-2">View All Orders</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Order Code</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($recentOrders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No recent orders recorded.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($order['order_code']) ?></td>
                                            <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                            <td><?= htmlspecialchars($order['product_name']) ?></td>
                                            <td class="fw-bold text-success">₹<?= number_format($order['amount'], 2) ?></td>
                                            <td>
                                                <span class="badge <?= $order['status'] === 'approved' ? 'bg-success' : ($order['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                                    <?= ucfirst(htmlspecialchars($order['status'])) ?>
                                                </span>
                                            </td>
                                            <td><?= date('d M Y', strtotime($order['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>