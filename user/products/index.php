<?php
require_once __DIR__ . '/../../includes/auth.php';
requireUser();

require_once __DIR__ . '/../../config/db.php';

$products = $pdo->query("SELECT * FROM products WHERE status = 'active' ORDER BY id DESC")->fetchAll();

include __DIR__ . '/../../includes/header.php';
?>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-3 col-lg-2 p-0 sidebar-wrapper">
            <?php include __DIR__ . '/../../includes/sidebar.php'; ?>
        </div>

        <div class="col-md-9 col-lg-10 p-4">
            <h2 class="fw-bold mb-4"><i class="bi bi-shop text-primary me-2"></i>Software Catalog</h2>

            <div class="row g-4">
                <?php if (empty($products)): ?>
                    <div class="col-12 text-center text-muted py-5">No active software products available at the moment.</div>
                <?php else: ?>
                    <?php foreach ($products as $p): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border-0 shadow-sm rounded-3">
                                <div class="card-body p-4 d-flex flex-column">
                                    <span class="badge bg-light text-dark border align-self-start mb-2"><?= htmlspecialchars($p['category']) ?></span>
                                    <h4 class="fw-bold mb-2"><?= htmlspecialchars($p['name']) ?></h4>
                                    <p class="text-muted small flex-grow-1"><?= htmlspecialchars($p['description']) ?></p>
                                    <div class="d-flex align-items-center justify-content-between pt-3 border-top mt-3">
                                        <h4 class="fw-bold text-success mb-0">₹<?= number_format($p['price'], 2) ?></h4>
                                        <a href="view.php?id=<?= $p['id'] ?>" class="btn btn-primary rounded-3">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php include __DIR__ . '/../../includes/footer.php'; ?>
