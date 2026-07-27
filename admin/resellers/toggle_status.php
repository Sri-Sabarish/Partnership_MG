<?php
require_once __DIR__ . '/../../includes/auth.php';
requireAdmin();

require_once __DIR__ . '/../../config/db.php';

$resellerId = intval($_GET['id'] ?? 0);
if ($resellerId > 0) {
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ? AND role = 'reseller'");
    $stmt->execute([$resellerId]);
    $user = $stmt->fetch();
    if ($user) {
        $newStatus = ($user['status'] == 1) ? 0 : 1;
        $upd = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $upd->execute([$newStatus, $resellerId]);
    }
}

header("Location: index.php");
exit();
