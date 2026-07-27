<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../../config/db.php';

$resellerId = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ? AND role = 'reseller'");
$stmt->execute([$resellerId]);
$reseller = $stmt->fetch();

if (!$reseller) {
    header("Location: index.php");
    exit();
}

$errorMsg = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $companyName = trim($_POST['company_name'] ?? '');
    $upiId = trim($_POST['upi_id'] ?? '');
    $commissionRate = floatval($_POST['commission_rate'] ?? 10.00);
    $status = intval($_POST['status'] ?? 1);
    $password = trim($_POST['password'] ?? '');

    if (empty($name) || empty($email)) {
        $errorMsg = "Name and Email are required fields.";
    } else {
        $chk = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $chk->execute([$email, $resellerId]);
        if ($chk->fetch()) {
            $errorMsg = "An account with this email address already exists.";
        } else {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $upd = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, company_name = ?, upi_id = ?, commission_rate = ?, status = ?, password = ? WHERE id = ?");
                $upd->execute([$name, $email, $phone, $companyName, $upiId, $commissionRate, $status, $hash, $resellerId]);
            } else {
                $upd = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, company_name = ?, upi_id = ?, commission_rate = ?, status = ? WHERE id = ?");
                $upd->execute([$name, $email, $phone, $companyName, $upiId, $commissionRate, $status, $resellerId]);
            }
            $successMsg = "Reseller account updated successfully!";
            
            // Reload reseller data
            $stmt->execute([$resellerId]);
            $reseller = $stmt->fetch();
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
                    <h2 class="fw-bold mb-1"><i class="bi bi-pencil text-primary me-2"></i>Edit Reseller Account</h2>
                    <p class="text-muted mb-0">Update reseller details and active permissions</p>
                </div>
            </div>

            <?php if (!empty($successMsg)): ?>
                <div class="alert alert-success border-0 rounded-3 shadow-sm mb-4">
                    <i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($successMsg) ?>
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
                            <input type="text" name="name" class="form-control rounded-2" value="<?= htmlspecialchars($reseller['name']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Email Address <span class="text-danger">*</span></label>
                            <input type="email" name="email" class="form-control rounded-2" value="<?= htmlspecialchars($reseller['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Phone Number</label>
                            <input type="text" name="phone" class="form-control rounded-2" value="<?= htmlspecialchars($reseller['phone'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Company Name</label>
                            <input type="text" name="company_name" class="form-control rounded-2" value="<?= htmlspecialchars($reseller['company_name'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">UPI ID</label>
                            <input type="text" name="upi_id" class="form-control rounded-2" value="<?= htmlspecialchars($reseller['upi_id'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Commission Rate (%)</label>
                            <input type="number" step="0.01" name="commission_rate" class="form-control rounded-2" value="<?= htmlspecialchars($reseller['commission_rate'] ?? '10.00') ?>">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Account Status</label>
                            <select name="status" class="form-select rounded-2">
                                <option value="1" <?= ($reseller['status'] ?? 1) == 1 ? 'selected' : '' ?>>Active</option>
                                <option value="0" <?= ($reseller['status'] ?? 1) == 0 ? 'selected' : '' ?>>Disabled</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-semibold">Reset Password (Optional)</label>
                            <input type="password" name="password" class="form-control rounded-2" placeholder="Leave blank to keep unchanged">
                        </div>

                        <div class="col-12 mt-4">
                            <button type="submit" class="btn btn-primary rounded-3 px-4 py-2 fw-semibold">
                                <i class="bi bi-save me-1"></i> Save Reseller Changes
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
