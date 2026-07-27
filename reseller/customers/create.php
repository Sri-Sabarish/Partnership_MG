<?php
require_once __DIR__ . '/../../includes/auth.php';
requireReseller();

require_once __DIR__ . '/../../config/db.php';

$resellerId = getUserId();
$errorMsg = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = trim($_POST['password'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $companyName = trim($_POST['company_name'] ?? '');
    $address = trim($_POST['address'] ?? '');

    if (empty($name) || empty($email) || empty($password)) {
        $errorMsg = "Name, Email, and Password are required fields.";
    } else {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $chk->execute([$email]);
        if ($chk->fetch()) {
            $errorMsg = "An account with this email address already exists.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            // Automatically set referred_by_reseller_id to the current reseller's ID
            $ins = $pdo->prepare("INSERT INTO users (name, email, password, role, phone, company_name, address, referred_by_reseller_id, status) VALUES (?, ?, ?, 'user', ?, ?, ?, ?, 1)");
            $ins->execute([$name, $email, $hash, $phone, $companyName, $address, $resellerId]);

            $successMsg = "Customer account ($name) created successfully and assigned to your reseller portfolio!";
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
            <a href="index.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i> Back to Customers</a>

            <div class="d-flex align-items-center justify-content-between mb-4 border-bottom pb-3">
                <div>
                    <h2 class="fw-bold mb-1"><i class="bi bi-person-plus text-primary me-2"></i>Add New Customer</h2>
                    <p class="text-muted mb-0">Register a new customer account directly under your reseller portfolio</p>
                </div>
            </div>

            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($successMsg) ?>
                    <div class="mt-2"><a href="index.php" class="btn btn-sm btn-success">View Customers List</a></div>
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
                            <label class="form-label text-muted small fw-semibold">Customer Name <span class="text-danger">*</span></label>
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
                            <label class="form-label text-muted small fw-semibold">Referred By</label>
                            <input type="text" class="form-control rounded-2 bg-light text-primary fw-bold" value="Your Account (ID: #<?= $resellerId ?>)" readonly>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-muted small fw-semibold">Address</label>
                            <textarea name="address" class="form-control rounded-2" rows="2"></textarea>
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                                <i class="bi bi-person-check me-1"></i> Register Customer Account
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
