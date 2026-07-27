<?php
require_once __DIR__ . '/../../includes/auth.php';
requireUser();

require_once __DIR__ . '/../../config/db.php';

$userId = getUserId();
$stmt = $pdo->prepare("SELECT o.*, p.name as product_name 
                        FROM orders o 
                        JOIN products p ON o.product_id = p.id 
                        WHERE o.user_id = ? 
                        ORDER BY o.id DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="fw-bold mb-4"><i class="bi bi-receipt text-primary me-2"></i>My Orders & Payment Status</h2>

            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Order Code</th>
                                    <th>Software Product</th>
                                    <th>Amount</th>
                                    <th>Transaction ID</th>
                                    <th>Submitted On</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">No payment records or order history.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $o): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($o['order_code']) ?></td>
                                            <td class="fw-bold"><?= htmlspecialchars($o['product_name']) ?></td>
                                            <td class="fw-bold text-success">₹<?= number_format($o['amount'], 2) ?></td>
                                            <td><code><?= htmlspecialchars($o['transaction_id'] ?? 'N/A') ?></code></td>
                                            <td><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></td>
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
