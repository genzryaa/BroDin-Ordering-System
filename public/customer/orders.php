<?php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_customer.php';
$pdo = getDB();

$stmt = $pdo->prepare('
    SELECT o.*, GROUP_CONCAT(CONCAT(f.name, " (x", oi.quantity, ")") SEPARATOR ", ") AS items_summary
    FROM orders o
    JOIN order_items oi ON o.id = oi.order_id
    JOIN food_items f ON oi.food_id = f.id
    WHERE o.customer_id = :customer_id
    GROUP BY o.id
    ORDER BY o.created_at DESC
');
$stmt->execute(['customer_id' => $_SESSION['customer_id']]);
$orders = $stmt->fetchAll();

$statusColors = [
    'Pending'          => 'secondary',
    'Preparing'        => 'warning text-dark',
    'Out for Delivery' => 'info text-dark',
    'Delivered'        => 'success',
    'Cancelled'        => 'danger',
];

$pageTitle = 'My Orders | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_customer.php';
?>
<main class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-receipt-cutoff me-2"></i>My Order History</h2>

    <?php if (empty($orders)): ?>
        <div class="alert alert-light border">You haven't placed any orders yet. <a href="menu.php">Explore the menu!</a></div>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($orders as $order): ?>
                <?php $badgeClass = $statusColors[$order['order_status']] ?? 'secondary'; ?>
                <div class="col-12">
                    <div class="card border-0 shadow-sm p-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <span class="fw-bold fs-5 me-2"><?= e($order['order_code']) ?></span>
                                <span class="badge bg-<?= $badgeClass ?>"><?= e($order['order_status']) ?></span>
                                <div class="text-muted small mt-1"><?= e($order['items_summary']) ?></div>
                                <div class="text-muted small">Ordered on <?= date('d M Y, h:i A', strtotime($order['created_at'])) ?> &bull; <?= e($order['payment_method']) ?></div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold fs-5">RM <?= number_format((float)$order['total_amount'], 2) ?></div>
                                <small class="text-muted">Payment: <?= e($order['payment_status']) ?></small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>