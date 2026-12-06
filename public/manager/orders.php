<?php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';
$pdo = getDB();

$orders = $pdo->query("
    SELECT o.*, c.full_name AS customer_name, c.phone AS customer_phone,
           GROUP_CONCAT(CONCAT(f.name, ' x', oi.quantity) SEPARATOR ', ') AS items_list
    FROM orders o
    JOIN customers c ON o.customer_id = c.id
    JOIN order_items oi ON o.id = oi.order_id
    JOIN food_items f ON oi.food_id = f.id
    GROUP BY o.id
    ORDER BY o.created_at DESC
")->fetchAll();

$statuses = ['Pending', 'Preparing', 'Out for Delivery', 'Delivered', 'Cancelled'];
$pageTitle = 'Manage Orders | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-4">
    <h2 class="fw-bold mb-4">Customer Orders</h2>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= e($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Status Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td>
                                <strong><?= e($order['order_code']) ?></strong><br>
                                <small class="text-muted"><?= date('d M, h:i A', strtotime($order['created_at'])) ?></small>
                            </td>
                            <td>
                                <?= e($order['customer_name']) ?><br>
                                <small class="text-muted"><?= e($order['customer_phone']) ?></small>
                            </td>
                            <td class="small" style="max-width: 240px;"><?= e($order['items_list']) ?></td>
                            <td class="fw-bold">RM <?= number_format((float)$order['total_amount'], 2) ?></td>
                            <td>
                                <?= e($order['payment_method']) ?><br>
                                <span class="badge bg-<?= $order['payment_status'] === 'Paid' ? 'success' : 'secondary' ?>">
                                    <?= e($order['payment_status']) ?>
                                </span>
                            </td>
                            <td>
                                <form action="/brodin-ordering-system/src/Actions/order/update_order.php" method="POST" class="d-flex gap-2">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="order_id" value="<?= (int)$order['id'] ?>">
                                    <select name="order_status" class="form-select form-select-sm">
                                        <?php foreach ($statuses as $st): ?>
                                            <option value="<?= $st ?>" <?= $order['order_status'] === $st ? 'selected' : '' ?>><?= $st ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button type="submit" class="btn btn-sm btn-dark">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>