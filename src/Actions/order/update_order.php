<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Middleware/auth_manager.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/manager/orders.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$orderId     = (int)($_POST['order_id'] ?? 0);
$orderStatus = $_POST['order_status'] ?? '';
$allowed     = ['Pending', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];

if ($orderId > 0 && in_array($orderStatus, $allowed, true)) {
    $pdo = getDB();
    // Automatically mark COD orders as Paid when Delivered
    if ($orderStatus === 'Delivered') {
        $stmt = $pdo->prepare('UPDATE orders SET order_status = :status, payment_status = "Paid" WHERE id = :id');
    } else {
        $stmt = $pdo->prepare('UPDATE orders SET order_status = :status WHERE id = :id');
    }
    $stmt->execute(['status' => $orderStatus, 'id' => $orderId]);
    $_SESSION['flash_success'] = "Order status updated to '{$orderStatus}'.";
}

header('Location: /brodin-ordering-system/public/manager/orders.php');
exit;