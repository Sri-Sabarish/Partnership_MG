<?php
require_once __DIR__ . '/../../includes/auth.php';
requireReseller();

require_once __DIR__ . '/../../config/db.php';

$resellerId = getUserId();
$customerId = intval($_GET['id'] ?? 0);

if ($customerId > 0) {
    $stmt = $pdo->prepare("SELECT status FROM users WHERE id = ? AND referred_by_reseller_id = ? AND role = 'user'");
    $stmt->execute([$customerId, $resellerId]);
    $user = $stmt->fetch();
    if ($user) {
        $newStatus = ($user['status'] == 1) ? 0 : 1;
        $upd = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $upd->execute([$newStatus, $customerId]);
    }
}

header("Location: index.php");
exit();
