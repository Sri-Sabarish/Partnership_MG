<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../../config/db.php';

$errorMsg = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $companyName = trim($_POST['company_name'] ?? '');
    $upiId = trim($_POST['upi_id'] ?? '');
    $commissionRate = floatval($_POST['commission_rate'] ?? 10.00);

    if (empty($name) || empty($email) || empty($password)) {
        $errorMsg = "Name, Email, and Password are required fields.";
    } else {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $errorMsg = "An account with this email address already exists.";
        } else {
            // Auto-generate referral code (e.g. REF004)
            $refCountStmt = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'reseller'");
            $count = $refCountStmt->fetchColumn() + 1;
            $referralCode = 'REF' . str_pad($count, 3, '0', STR_PAD_LEFT);

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $ins = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, company_name, upi_id, referral_code, commission_rate, status) VALUES (?, ?, ?, 'reseller', ?, ?, ?, ?, ?, 1)");
            $ins->execute([$name, $email, $hash, $phone, $companyName, $upiId, $referralCode, $commissionRate]);

            $successMsg = "Reseller account ($name) created successfully with referral code $referralCode!";
        }
    }
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <a href="index.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i> Back to Resellers</a>

            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold mb-1"><i class="bi bi-person-plus text-primary me-2"></i>Add New Reseller</h2>
                    <p class="text-muted mb-0">Register a new partner reseller in the system</p>
                </div>
            </div>

            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($successMsg) ?>
                    <div class="mt-2"><a href="index.php" class="btn btn-sm btn-success">View Resellers List</a></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorMsg)): ?>
                <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><?= htmlspecialchars($errorMsg) ?>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 max-w-700">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Reseller Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control rounded-2" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Password <span class="text-danger">*</span></label>
                            <input type="password" name="password" class="form-control rounded-2" required placeholder="••••••••••••">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control rounded-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Company Name</label>
                            <input type="text" name="company_name" class="form-control rounded-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">UPI ID (For Payouts)</label>
                            <input type="text" name="upi_id" class="form-control rounded-2">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Commission Rate (%)</label>
                            <input type="number" step="0.01" name="commission_rate" class="form-control rounded-2" value="10.00">
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                                <i class="bi bi-person-check me-1"></i> Create Reseller Account
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
