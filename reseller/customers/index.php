<?php
require_once __DIR__ . '/../../includes/auth.php';
requireReseller();

require_once __DIR__ . '/../../config/db.php';

$userId = getUserId();
$custStmt = $pdo->prepare("SELECT u.*, 
                                  (SELECT COUNT(*) FROM orders o WHERE o.user_id = u.id AND o.status = 'approved') as total_orders
                           FROM users u 
                           WHERE u.referred_by_reseller_id = ? AND u.role = 'user' 
                           ORDER BY u.id DESC");
$custStmt->execute([$userId]);
$customers = $custStmt->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold mb-1"><i class="bi bi-people text-primary me-2"></i>My Referred Customers</h2>
                    <p class="text-muted mb-0">Manage customer accounts and assigned subscriptions</p>
                </div>
                <a href="create.php" class="btn btn-primary rounded-3">
                    <i class="bi bi-person-plus me-1"></i> Add New Customer
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Customer Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Company</th>
                                    <th>Purchases</th>
                                    <th>Total Spent</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($customers)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">No referred customers registered yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($customers as $cust): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($cust['id']) ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($cust['name']) ?></td>
                                            <td><?= htmlspecialchars($cust['email']) ?></td>
                                            <td><?= htmlspecialchars($cust['phone'] ?? 'N/A') ?></td>
                                            <td><?= htmlspecialchars($cust['company_name'] ?? 'Individual') ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($cust['total_orders']) ?> orders</span></td>
                                            <td class="fw-bold text-success">₹<?= number_format($cust['total_spent'] ?? 0, 2) ?></td>
                                            <td>
                                                <?php if (($cust['status'] ?? 1) == 1): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Disabled</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <a href="view.php?id=<?= $cust['id'] ?>" class="btn btn-sm btn-outline-info me-1" title="View Customer Details"><i class="bi bi-eye"></i></a>
                                                <a href="edit.php?id=<?= $cust['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit Customer"><i class="bi bi-pencil"></i></a>
                                                <a href="toggle_status.php?id=<?= $cust['id'] ?>" class="btn btn-sm <?= ($cust['status'] ?? 1) == 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>" title="Toggle Active Status" onclick="return confirm('Toggle active status for this customer?')">
                                                    <i class="bi <?= ($cust['status'] ?? 1) == 1 ? 'bi-slash-circle' : 'bi-check-circle' ?>"></i>
                                                </a>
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
