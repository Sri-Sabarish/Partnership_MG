<?php
require_once __DIR__ . '/../../includes/auth.php';
requireUser();

require_once __DIR__ . '/../../config/db.php';

$productId = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    header("Location: index.php");
    exit();
}

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <a href="index.php" class="btn btn-sm btn-outline-secondary mb-3"><i class="bi bi-arrow-left me-1"></i> Back to Catalog</a>

            <div class="card border-0 shadow-sm rounded-3 bg-white p-4 max-w-700">
                <span class="badge bg-light text-dark border align-self-start mb-2"><?= htmlspecialchars($product['category']) ?></span>
                <h2 class="fw-bold mb-3"><?= htmlspecialchars($product['name']) ?></h2>
                <p class="text-muted leading-relaxed mb-4"><?= htmlspecialchars($product['description']) ?></p>

                <div class="p-3 bg-light rounded-3 mb-4 d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small d-block">Price:</span>
                        <h3 class="fw-bold text-success mb-0">₹<?= number_format($product['price'], 2) ?></h3>
                    </div>
                    <div>
                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> Instant Activation</span>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <a href="../payments/upload.php?product_id=<?= $product['id'] ?>" class="btn btn-primary btn-lg rounded-3 px-4">
                        <i class="bi bi-bag-check me-2"></i> Purchase Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
