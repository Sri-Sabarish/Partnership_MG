<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../../config/db.php';

$orders = $pdo->query("SELECT o.*, u.name as user_name, u.email as user_email, p.name as product_name 
                        FROM orders o 
                        JOIN users u ON o.user_id = u.id 
                        JOIN products p ON o.product_id = p.id 
                        ORDER BY o.id DESC")->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="fw-bold mb-4"><i class="bi bi-credit-card text-warning me-2"></i>Payment Requests & Orders</h2>

            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Code</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Amount</th>
                                    <th>Payment Method</th>
                                    <th>Transaction ID</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($orders)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">No payment requests found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($orders as $order): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($order['order_code']) ?></td>
                                            <td>
                                                <div class="fw-bold"><?= htmlspecialchars($order['user_name']) ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($order['user_email']) ?></div>
                                            </td>
                                            <td><?= htmlspecialchars($order['product_name']) ?></td>
                                            <td class="fw-bold text-success">₹<?= number_format($order['amount'], 2) ?></td>
                                            <td><?= htmlspecialchars($order['payment_method'] ?? 'UPI') ?></td>
                                            <td><code><?= htmlspecialchars($order['transaction_id'] ?? 'N/A') ?></code></td>
                                            <td>
                                                <span class="badge <?= $order['status'] === 'approved' ? 'bg-success' : ($order['status'] === 'pending' ? 'bg-warning text-dark' : 'bg-danger') ?>">
                                                    <?= ucfirst(htmlspecialchars($order['status'])) ?>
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
