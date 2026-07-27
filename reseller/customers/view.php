<?php
require_once __DIR__ . '/../../includes/auth.php';
requireReseller();

require_once __DIR__ . '/../../config/db.php';

$resellerId = getUserId();
$customerId = intval($_GET['id'] ?? 0);

// Fetch customer assigned to this reseller
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND referred_by_reseller_id = ? AND role = 'user'");
$stmt->execute([$customerId, $resellerId]);
$customer = $stmt->fetch();

if (!$customer) {
    header("Location: index.php");
    exit();
}

// Fetch customer's orders
$ordersStmt = $pdo->prepare("SELECT o.*, p.name as product_name, p.category 
                             FROM orders o 
                             JOIN products p ON o.product_id = p.id 
                             WHERE o.user_id = ? 
                             ORDER BY o.id DESC");
$ordersStmt->execute([$customerId]);
$orders = $ordersStmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <a href="index.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i> Back to Customers</a>

            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold mb-1"><i class="bi bi-person-bounding-box text-primary me-2"></i>Customer Details: <?= htmlspecialchars($customer['name']) ?></h2>
                    <p class="text-muted mb-0">Assigned customer profile & order history</p>
                </div>
                <div>
                    <a href="edit.php?id=<?= $customer['id'] ?>" class="btn btn-primary btn-sm rounded-2 me-1"><i class="bi bi-pencil me-1"></i> Edit Profile</a>
                    <?php if (($customer['status'] ?? 1) == 1): ?>
                        <span class="badge bg-success fs-6"><i class="bi bi-check-circle me-1"></i> Active</span>
                    <?php else: ?>
                        <span class="badge bg-danger fs-6"><i class="bi bi-slash-circle me-1"></i> Disabled</span>
                    <?php endif; ?>
                </div>
            </div>

            <div class="row g-4 mb-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100">
                        <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark"><i class="bi bi-person-lines-fill me-2 text-primary"></i>Contact Information</h5>
                        <div class="mb-2"><strong>Name:</strong> <?= htmlspecialchars($customer['name']) ?></div>
                        <div class="mb-2"><strong>Email:</strong> <?= htmlspecialchars($customer['email']) ?></div>
                        <div class="mb-2"><strong>Phone:</strong> <?= htmlspecialchars($customer['phone'] ?? 'N/A') ?></div>
                        <div class="mb-2"><strong>Company:</strong> <?= htmlspecialchars($customer['company_name'] ?? 'N/A') ?></div>
                        <div class="mb-2"><strong>Address:</strong> <?= htmlspecialchars($customer['address'] ?? 'N/A') ?></div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-3 bg-white p-4 h-100">
                        <h5 class="fw-bold mb-3 border-bottom pb-2 text-dark"><i class="bi bi-graph-up-arrow me-2 text-success"></i>Account Metrics</h5>
                        <div class="mb-3">
                            <span class="text-muted small d-block">Total Orders Submitted:</span>
                            <h3 class="fw-bold mb-0 text-dark"><?= count($orders) ?></h3>
                        </div>
                        <div class="mb-2">
                            <span class="text-muted small d-block">Total Amount Spent:</span>
                            <h3 class="fw-bold mb-0 text-success">₹<?= number_format($customer['total_spent'] ?? 0, 2) ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Orders Table -->
            <div class="card border-0 shadow-sm rounded-3 bg-white mb-4">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="fw-bold mb-0"><i class="bi bi-receipt me-2 text-primary"></i>Order & Purchase History</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Order Code</th>
                                    <th>Software Product</th>
                                    <th>Amount</th>
                                    <th>Transaction ID</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No orders found for this customer.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $o): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($o['order_code']) ?></td>
                                            <td class="fw-bold"><?= htmlspecialchars($o['product_name']) ?></td>
                                            <td class="fw-bold text-success">₹<?= number_format($o['amount'], 2) ?></td>
                                            <td><code><?= htmlspecialchars($o['transaction_id'] ?? 'N/A') ?></code></td>
                                            <td><?= date('d M Y', strtotime($o['created_at'])) ?></td>
                                            <td>
                                                <span class="badge <?= $o['status'] === 'approved' ? 'bg-success' : ($o['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                                    <?= ucfirst(htmlspecialchars($o['status'])) ?>
                                                </span>
                                            </td>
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

<?php include __DIR__ . '/../../includes/footer.php'; ?>
