<?php
require_once __DIR__ . '/../../includes/auth.php';
requireReseller();

require_once __DIR__ . '/../../config/db.php';

$userId = getUserId();
$commStmt = $pdo->prepare("SELECT c.*, o.order_code, u.name as customer_name, p.name as product_name 
                            FROM commissions c 
                            JOIN orders o ON c.order_id = o.id 
                            JOIN users u ON o.user_id = u.id 
                            JOIN products p ON o.product_id = p.id 
                            WHERE c.reseller_id = ? 
                            ORDER BY c.id DESC");
$commStmt->execute([$userId]);
$commissions = $commStmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="fw-bold mb-4"><i class="bi bi-cash-stack text-success me-2"></i>My Commissions</h2>

            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Order Code</th>
                                    <th>Customer</th>
                                    <th>Product</th>
                                    <th>Sale Amount</th>
                                    <th>Commission Rate</th>
                                    <th>Commission Earned</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($commissions)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4 text-muted">No commission records found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($commissions as $comm): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($comm['order_code']) ?></td>
                                            <td><?= htmlspecialchars($comm['customer_name']) ?></td>
                                            <td><?= htmlspecialchars($comm['product_name']) ?></td>
                                            <td>₹<?= number_format($comm['sale_amount'], 2) ?></td>
                                            <td><?= htmlspecialchars($comm['commission_rate'] ?? '10.00') ?>%</td>
                                            <td class="fw-bold text-success">₹<?= number_format($comm['commission_amount'], 2) ?></td>
                                            <td>
                                                <span class="badge <?= $comm['status'] === 'paid' ? 'bg-success' : 'bg-warning text-dark' ?>">
                                                    <?= ucfirst(htmlspecialchars($comm['status'])) ?>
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
