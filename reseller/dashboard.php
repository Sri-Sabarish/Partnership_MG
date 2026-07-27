<?php
require_once __DIR__ . '/../includes/auth.php';
requireReseller();

require_once __DIR__ . '/../config/db.php';

$userId = getUserId();

// Fetch reseller user record
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$reseller = $stmt->fetch();

$refCode = $reseller['referral_code'] ?? 'REF001';

// Customer stats
$custStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE referred_by_reseller_id = ?");
$custStmt->execute([$userId]);
$totalCustomers = $custStmt->fetchColumn();

$actCustStmt = $pdo->prepare("SELECT COUNT(*) FROM users WHERE referred_by_reseller_id = ? AND status = 1");
$actCustStmt->execute([$userId]);
$activeCustomers = $actCustStmt->fetchColumn();

// Commission & sales stats
$commStmt = $pdo->prepare("SELECT SUM(commission_amount) as total_comm, COUNT(*) as total_sales FROM commissions WHERE reseller_id = ?");
$commStmt->execute([$userId]);
$commStats = $commStmt->fetch();
$totalCommission = $commStats['total_comm'] ?? 0.00;
$totalSales = $commStats['total_sales'] ?? 0;

// Recent Customers
$recCustStmt = $pdo->prepare("SELECT * FROM users WHERE referred_by_reseller_id = ? ORDER BY id DESC LIMIT 5");
$recCustStmt->execute([$userId]);
$recentCustomers = $recCustStmt->fetchAll();

// Recent Commissions
$recentCommStmt = $pdo->prepare("SELECT c.*, o.order_code, u.name as customer_name, p.name as product_name 
                                  FROM commissions c 
                                  JOIN orders o ON c.order_id = o.id 
                                  JOIN users u ON o.user_id = u.id 
                                  JOIN products p ON o.product_id = p.id 
                                  WHERE c.reseller_id = ? 
                                  ORDER BY c.id DESC LIMIT 5");
$recentCommStmt->execute([$userId]);
$recentCommissions = $recentCommStmt->fetchAll();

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
                    <h2 class="fw-bold mb-1"><i class="bi bi-shop text-purple me-2"></i>Reseller Business Dashboard</h2>
                    <p class="text-muted mb-0">Welcome back, <strong><?= htmlspecialchars(getUserName()) ?></strong>!</p>
                </div>
                <span class="badge bg-purple px-3 py-2 fs-6"><i class="bi bi-patch-check me-1"></i> Authorized Partner</span>
            </div>

            <!-- Referral Code Banner -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-link-45deg me-1 text-primary"></i> Your Referral Code & Link</h5>
                        <p class="text-muted small mb-md-0">Share your referral link with clients to earn automatic commission payouts.</p>
                    </div>
                    <div class="col-md-4">
                        <div class="input-group">
                            <input type="text" id="refLinkInput" class="form-control fw-bold text-primary" value="<?= htmlspecialchars($refCode) ?>" readonly>
                            <button class="btn btn-primary" onclick="copyReferralCode()"><i class="bi bi-copy me-1"></i> Copy Code</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metrics Cards -->
            <div class="row g-4 mb-4">
                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Total Customers</span>
                                <div class="bg-primary-subtle text-primary rounded-2 p-2"><i class="bi bi-people fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0"><?= $totalCustomers ?></h2>
                            <small class="text-muted">Assigned client accounts</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Active Customers</span>
                                <div class="bg-success-subtle text-success rounded-2 p-2"><i class="bi bi-person-check fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0 text-success"><?= $activeCustomers ?></h2>
                            <small class="text-muted">Active accounts</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Completed Sales</span>
                                <div class="bg-info-subtle text-info rounded-2 p-2"><i class="bi bi-bag-check fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0"><?= $totalSales ?></h2>
                            <small class="text-muted">Referred orders</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm rounded-3 bg-white">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="text-muted fw-semibold small">Total Commissions</span>
                                <div class="bg-success-subtle text-success rounded-2 p-2"><i class="bi bi-cash-stack fs-4"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0 text-success">₹<?= number_format($totalCommission, 2) ?></h2>
                            <small class="text-muted">Earnings to date</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Action Links -->
            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge-fill text-warning me-2"></i>Reseller Management Actions</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="customers/create.php" class="btn btn-primary rounded-3 px-3 py-2"><i class="bi bi-person-plus me-1"></i> Register New Customer</a>
                    <a href="customers/index.php" class="btn btn-outline-primary rounded-3 px-3 py-2"><i class="bi bi-people me-1"></i> View Customers Portfolio</a>
                    <a href="commissions/index.php" class="btn btn-outline-success rounded-3 px-3 py-2"><i class="bi bi-cash-stack me-1"></i> View Commission Ledger</a>
                    <a href="profile.php" class="btn btn-outline-secondary rounded-3 px-3 py-2"><i class="bi bi-person me-1"></i> My Partner Profile</a>
                </div>
            </div>

            <!-- Recent Customer Registrations & Commissions Tables -->
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Recent Referred Customers</h5>
                            <a href="customers/index.php" class="btn btn-sm btn-outline-primary rounded-2">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Name</th>
                                            <th>Email</th>
                                            <th>Company</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recentCustomers)): ?>
                                            <tr><td colspan="3" class="text-center py-4 text-muted">No customers registered yet.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($recentCustomers as $c): ?>
                                                <tr>
                                                    <td class="ps-4 fw-bold"><?= htmlspecialchars($c['name']) ?></td>
                                                    <td><?= htmlspecialchars($c['email']) ?></td>
                                                    <td><?= htmlspecialchars($c['company_name'] ?? 'Individual') ?></td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="card border-0 shadow-sm rounded-3 bg-white h-100">
                        <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                            <h5 class="fw-bold mb-0"><i class="bi bi-cash-stack me-2 text-success"></i>Recent Commissions</h5>
                            <a href="commissions/index.php" class="btn btn-sm btn-outline-success rounded-2">View All</a>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-4">Order Code</th>
                                            <th>Product</th>
                                            <th>Earned</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (empty($recentCommissions)): ?>
                                            <tr><td colspan="3" class="text-center py-4 text-muted">No commissions earned yet.</td></tr>
                                        <?php else: ?>
                                            <?php foreach ($recentCommissions as $comm): ?>
                                                <tr>
                                                    <td class="ps-4 fw-semibold"><?= htmlspecialchars($comm['order_code']) ?></td>
                                                    <td><?= htmlspecialchars($comm['product_name']) ?></td>
                                                    <td class="fw-bold text-success">₹<?= number_format($comm['commission_amount'], 2) ?></td>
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
    </div>
</div>

<script>
function copyReferralCode() {
    const input = document.getElementById('refLinkInput');
    input.select();
    document.execCommand('copy');
    alert('Referral Code copied to clipboard: ' + input.value);
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
