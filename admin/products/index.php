<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../../config/db.php';

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();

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
                    <h2 class="fw-bold mb-1"><i class="bi bi-box-seam text-primary me-2"></i>Product Catalog</h2>
                    <p class="text-muted mb-0">Manage software products, pricing, and stock</p>
                </div>
                <a href="create.php" class="btn btn-primary rounded-3">
                    <i class="bi bi-plus-lg me-1"></i> Add New Product
                </a>
            </div>

            <div class="card border-0 shadow-sm rounded-3 bg-white">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">ID</th>
                                    <th>Product Name</th>
                                    <th>Category</th>
                                    <th>Price (₹)</th>
                                    <th>Cost Price (₹)</th>
                                    <th>Stock</th>
                                    <th>Status</th>
                                    <th class="pe-4 text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($products)): ?>
                                    <tr>
                                        <td colspan="8" class="text-center py-4 text-muted">No products found.</td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($products as $product): ?>
                                        <tr>
                                            <td class="ps-4 fw-semibold"><?= htmlspecialchars($product['id']) ?></td>
                                            <td class="fw-bold text-dark"><?= htmlspecialchars($product['name']) ?></td>
                                            <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($product['category'] ?? 'Software') ?></span></td>
                                            <td class="fw-bold text-success">₹<?= number_format($product['price'], 2) ?></td>
                                            <td class="text-muted">₹<?= number_format($product['cost_price'] ?? 0, 2) ?></td>
                                            <td><span class="badge bg-info-subtle text-info fw-semibold"><?= htmlspecialchars($product['current_stock'] ?? 0) ?></span></td>
                                            <td>
                                                <span class="badge <?= ($product['status'] ?? 'active') === 'active' ? 'bg-success' : 'bg-secondary' ?>">
                                                    <?= ucfirst(htmlspecialchars($product['status'] ?? 'active')) ?>
                                                </span>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <a href="edit.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil"></i></a>
                                                <a href="delete.php?id=<?= $product['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this product?')"><i class="bi bi-trash"></i></a>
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