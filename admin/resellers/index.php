<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../../config/db.php';

// Fetch all resellers with stats
$query = "SELECT r.*, 
                 (SELECT COUNT(*) FROM users c WHERE c.referred_by_reseller_id = r.id) as customer_count,
                 (SELECT COALESCE(SUM(c.commission_amount), 0) FROM commissions c WHERE c.reseller_id = r.id) as total_commission_earned
          FROM users r 
          WHERE r.role = 'reseller' 
          ORDER BY r.id DESC";
$resellers = $pdo->query($query)->fetchAll();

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
                    <h2 class="fw-bold mb-1"><i class="bi bi-shop text-purple me-2"></i>Resellers Management</h2>
                    <p class="text-muted mb-0">Create, edit, and control partner reseller accounts</p>
                </div>
                <a href="create.php" class="btn btn-primary rounded-3">
                    <i class="bi bi-person-plus me-1"></i> Add New Reseller
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Reseller Name</th>
                                    <th>Email</th>
                                    <th>Referral Code</th>
                                    <th>Commission Rate</th>
                                    <th>Customers</th>
                                    <th>Commissions Earned</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($resellers)): ?>
                                    <tr>
                                        <td colspan="9" class="text-center py-4 text-muted">No resellers registered yet.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($resellers as $res): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($res['id']) ?></td>
                                            <td>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($res['name']) ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($res['company_name'] ?? 'Individual') ?></div>
                                            </td>
                                            <td><?= htmlspecialchars($res['email']) ?></td>
                                            <td><span class="badge bg-light text-primary border font-monospace"><?= htmlspecialchars($res['referral_code'] ?? 'N/A') ?></span></td>
                                            <td class="fw-bold"><?= htmlspecialchars($res['commission_rate'] ?? '10.00') ?>%</td>
                                            <td><span class="badge bg-info-subtle text-info fw-semibold"><?= htmlspecialchars($res['customer_count']) ?> customers</span></td>
                                            <td class="fw-bold text-success">₹<?= number_format($res['total_commission_earned'], 2) ?></td>
                                            <td>
                                                <?php if (($res['status'] ?? 1) == 1): ?>
                                                    <span class="badge bg-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">Disabled</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <a href="edit.php?id=<?= $res['id'] ?>" class="btn btn-sm btn-outline-primary me-1" title="Edit Reseller"><i class="bi bi-pencil"></i></a>
                                                <a href="toggle_status.php?id=<?= $res['id'] ?>" class="btn btn-sm <?= ($res['status'] ?? 1) == 1 ? 'btn-outline-danger' : 'btn-outline-success' ?>" title="Toggle Status" onclick="return confirm('Toggle active status for this reseller?')">
                                                    <i class="bi <?= ($res['status'] ?? 1) == 1 ? 'bi-slash-circle' : 'bi-check-circle' ?>"></i>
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
