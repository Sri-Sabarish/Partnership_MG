<?php
require_once __DIR__ . '/../includes/auth.php';
requireReseller();

require_once __DIR__ . '/../config/db.php';

$userId = getUserId();
$successMsg = '';
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $companyName = trim($_POST['company_name'] ?? '');
    $upiId = trim($_POST['upi_id'] ?? '');
    $address = trim($_POST['address'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($name) || empty($email)) {
        $errorMsg = "Name and Email are required fields.";
    } else {
        // Email uniqueness check
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $chk->execute([$email, $userId]);
        if ($chk->fetch()) {
            $errorMsg = "This email address is already registered.";
        } else {
            if (!empty($password)) {
                if (strlen($password) < 6) {
                    $errorMsg = "Password must be at least 6 characters long.";
                } else {
                    $hash = password_hash($password, PASSWORD_DEFAULT);
                    $upd = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, company_name = ?, upi_id = ?, address = ?, password = ? WHERE id = ?");
                    $upd->execute([$name, $email, $phone, $companyName, $upiId, $address, $hash, $userId]);
                    $successMsg = "Profile & Password updated successfully!";
                }
            } else {
                $upd = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, company_name = ?, upi_id = ?, address = ? WHERE id = ?");
                $upd->execute([$name, $email, $phone, $companyName, $upiId, $address, $userId]);
                $successMsg = "Profile updated successfully!";
            }

            if (empty($errorMsg)) {
                // Refresh active session variables immediately
                $_SESSION['user_name'] = $name;
                $_SESSION['name'] = $name;
                $_SESSION['user_email'] = $email;
            }
        }
    }
}

// Fetch latest user details
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$userId]);
$user = $stmt->fetch();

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
                    <h2 class="fw-bold mb-1"><i class="bi bi-person text-purple me-2"></i>Reseller Partner Profile</h2>
                    <p class="text-muted mb-0">Manage your business contact details and referral payout accounts</p>
                </div>
                <span class="badge bg-purple px-3 py-2 fs-6"><i class="bi bi-shop me-1"></i> Reseller Partner</span>
            </div>

            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div><?= htmlspecialchars($successMsg) ?></div>
                </div>
            <?php endif; ?>

            <?php if (!empty($errorMsg)): ?>
                <div class="alert alert-danger border-0 rounded-3 shadow-sm mb-4 d-flex align-items-center gap-2">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div><?= htmlspecialchars($errorMsg) ?></div>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 max-w-700">
                <form method="POST">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Partner Name <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control rounded-2" value="<?= htmlspecialchars($user['name'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control rounded-2" value="<?= htmlspecialchars($user['email'] ?? '') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control rounded-2" value="<?= htmlspecialchars($user['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Company Name</label>
                            <input type="text" name="company_name" class="form-control rounded-2" value="<?= htmlspecialchars($user['company_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">UPI ID (For Payouts)</label>
                            <input type="text" name="upi_id" class="form-control rounded-2" value="<?= htmlspecialchars($user['upi_id'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Referral Code</label>
                            <input type="text" class="form-control rounded-2 bg-light text-primary fw-bold" value="<?= htmlspecialchars($user['referral_code'] ?? 'REF001') ?>" readonly>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label text-muted small fw-semibold">Office Address</label>
                            <textarea name="address" class="form-control rounded-2" rows="2"><?= htmlspecialchars($user['address'] ?? '') ?></textarea>
                        </div>

                        <hr class="my-3 text-muted">

                        <div class="col-md-12">
                            <label class="form-label text-muted small fw-semibold">New Password <span class="text-muted font-normal">(Leave blank to keep current password)</span></label>
                            <input type="password" name="password" class="form-control rounded-2" placeholder="••••••••••••">
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>
