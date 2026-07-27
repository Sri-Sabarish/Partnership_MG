<?php
require_once __DIR__ . '/../includes/auth.php';
requireUser();

require_once __DIR__ . '/../config/db.php';

$userId = getUserId();

// Fetch user profile
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

// Fetch user's approved purchases / subscriptions
$purchasesStmt = $pdo->prepare("SELECT pur.*, p.name as product_name, p.category, p.description, p.price, o.order_code, o.payment_method 
                                FROM purchases pur 
                                JOIN products p ON pur.product_id = p.id 
                                JOIN orders o ON pur.order_id = o.id 
                                WHERE pur.user_id = ? 
                                ORDER BY pur.id DESC");
$purchasesStmt->execute([$userId]);
$purchases = $purchasesStmt->fetchAll();

$totalSpent = 0.00;
foreach ($purchases as $p) {
    $totalSpent += floatval($p['amount']);
}

// Pending orders count
$pendingStmt = $pdo->prepare("SELECT COUNT(*) FROM orders WHERE user_id = ? AND status = 'pending'");
$pendingStmt->execute([$userId]);
$pendingOrdersCount = $pendingStmt->fetchColumn();

// Available software products count
$availableProductsCount = $pdo->query("SELECT COUNT(*) FROM products WHERE status = 'active'")->fetchColumn();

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
                    <h2 class="fw-bold mb-1"><i class="bi bi-speedometer2 text-primary me-2"></i>Customer Workspace</h2>
                    <p class="text-muted mb-0">Welcome back, <strong><?= htmlspecialchars(getUserName()) ?></strong>!</p>
                </div>
                <span class="badge bg-primary px-3 py-2 fs-6"><i class="bi bi-person-check me-1"></i> Active License Owner</span>
            </div>

            <!-- Customer Metrics -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Active Software Licenses</span>
                                <div class="bg-success-subtle text-success rounded-2 p-2"><i class="bi bi-box-seam fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0 text-success"><?= count($purchases) ?></h2>
                            <small class="text-muted">Purchased software tools</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Total Investments</span>
                                <div class="bg-primary-subtle text-primary rounded-2 p-2"><i class="bi bi-currency-rupee fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0 text-primary">₹<?= number_format($totalSpent, 2) ?></h2>
                            <small class="text-muted">Total spent on software</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Pending Verification</span>
                                <div class="bg-warning-subtle text-warning rounded-2 p-2"><i class="bi bi-clock-history fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0 text-warning"><?= $pendingOrdersCount ?></h2>
                            <small class="text-muted">Orders awaiting approval</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Available Software</span>
                                <div class="bg-info-subtle text-info rounded-2 p-2"><i class="bi bi-shop fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0"><?= $availableProductsCount ?></h2>
                            <small class="text-muted">Store applications</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Customer Actions</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="products/index.php" class="btn btn-primary rounded-3 px-3 py-2"><i class="bi bi-shop me-1"></i> Explore Software Store</a>
                    <a href="payments/status.php" class="btn btn-outline-primary rounded-3 px-3 py-2"><i class="bi bi-receipt me-1"></i> Order & Payment History</a>
                    <a href="profile.php" class="btn btn-outline-secondary rounded-3 px-3 py-2"><i class="bi bi-person me-1"></i> Edit Account Profile</a>
                </div>
            </div>

            <!-- Active Products Table -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                    <h5 class="fw-bold mb-0"><i class="bi bi-check-circle-fill text-success me-2"></i>My Active Software Licenses</h5>
                    <a href="products/index.php" class="btn btn-sm btn-outline-primary rounded-2">Browse Store</a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Order Code</th>
                                    <th>Software Product</th>
                                    <th>Category</th>
                                    <th>Amount Paid</th>
                                    <th>Activation Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($purchases)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">You have no active software licenses yet. Explore the software store to get started!</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($purchases as $p): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($p['order_code']) ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($p['product_name']) ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($p['category']) ?></span></td>
                                            <td class="fw-bold text-success">₹<?= number_format($p['amount'], 2) ?></td>
                                            <td><?= date('d M Y', strtotime($p['activated_at'])) ?></td>
                                            <td><span class="badge bg-success"><i class="bi bi-shield-check me-1"></i> Active License</span></td>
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
