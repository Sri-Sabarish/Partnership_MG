<?php
require_once __DIR__ . '/../../includes/auth.php';
requireUser();

require_once __DIR__ . '/../../config/db.php';

$productId = intval($_GET['product_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $txId = trim($_POST['transaction_id'] ?? '');
    $user_id = getUserId();
    
    if (empty($txId)) {
        $message = "Please provide your Payment Transaction ID / UTR.";
        $messageType = "danger";
    } else {
        $orderCode = 'ORD' . rand(100, 999) . rand(100, 999);
        $amount = $product['price'] ?? 500.00;
        
        $ins = $pdo->prepare("INSERT INTO orders (order_code, user_id, product_id, amount, payment_method, transaction_id, status) VALUES (?, ?, ?, ?, 'UPI', ?, 'pending')");
        $ins->execute([$orderCode, $user_id, $productId, $amount, $txId]);
        
        $message = "Payment submission recorded! Your order ($orderCode) is pending admin verification.";
        $messageType = "success";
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
            <h2 class="fw-bold mb-4"><i class="bi bi-upload text-primary me-2"></i>Submit Payment Proof</h2>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?= $messageType ?> rounded-3 max-w-600 mb-4">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 max-w-600">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Software Product</label>
                        <input type="text" class="form-control" value="<?= htmlspecialchars($product['name'] ?? 'Software Product') ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Amount to Pay</label>
                        <input type="text" class="form-control fw-bold text-success" value="₹<?= number_format($product['price'] ?? 0, 2) ?>" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">UPI ID / Bank Details</label>
                        <div class="p-3 bg-light rounded-3 font-monospace small">
                            UPI ID: partnership@okaxis<br>
                            Account: 50200088991122 | IFSC: HDFC0001234
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Transaction Reference / UTR Number</label>
                        <input type="text" name="transaction_id" class="form-control" placeholder="e.g. T2406012345 or 401234567890" required>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-3 w-100 py-2 fw-semibold">
                        <i class="bi bi-send me-1"></i> Submit Payment for Verification
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
