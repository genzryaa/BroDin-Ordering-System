<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Middleware/auth_manager.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/manager/menu-list.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$foodId = (int)($_POST['food_id'] ?? 0);
if ($foodId > 0) {
    $pdo = getDB();
    // Soft-disable if referenced in past orders, or delete if unused
    $check = $pdo->prepare('SELECT COUNT(*) FROM order_items WHERE food_id = :id');
    $check->execute(['id' => $foodId]);

    if ((int)$check->fetchColumn() > 0) {
        $stmt = $pdo->prepare('UPDATE food_items SET is_available = 0 WHERE id = :id');
        $stmt->execute(['id' => $foodId]);
        $_SESSION['flash_success'] = 'Item archived (hidden from menu) because it exists in historical orders.';
    } else {
        $stmt = $pdo->prepare('DELETE FROM food_items WHERE id = :id');
        $stmt->execute(['id' => $foodId]);
        $_SESSION['flash_success'] = 'Menu item deleted permanently.';
    }
}

header('Location: /brodin-ordering-system/public/manager/menu-list.php');
exit;