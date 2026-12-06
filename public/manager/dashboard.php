<?php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';
$pdo = getDB();

$totalRevenue  = (float)$pdo->query("SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE order_status != 'Cancelled'")->fetchColumn();
$totalOrders   = (int)$pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$pendingOrders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE order_status IN ('Pending', 'Preparing')")->fetchColumn();
$activeDishes  = (int)$pdo->query("SELECT COUNT(*) FROM food_items WHERE is_available = 1")->fetchColumn();

$topDishes = $pdo->query("
    SELECT f.name, SUM(oi.quantity) AS total_sold, SUM(oi.quantity * oi.unit_price) AS revenue
    FROM order_items oi
    JOIN food_items f ON oi.food_id = f.id
    JOIN orders o ON oi.order_id = o.id
    WHERE o.order_status != 'Cancelled'
    GROUP BY f.id
    ORDER BY total_sold DESC
    LIMIT 5
")->fetchAll();

$pageTitle = 'Manager Dashboard | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-0">Operations Dashboard</h2>
            <small class="text-muted">Real-time overview of BroDin Ordering System</small>
        </div>
        <a href="menu-add.php" class="btn btn-warning fw-bold"><i class="bi bi-plus-circle me-1"></i> Add New Dish</a>
    </div>

    <!-- KPI Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted text-uppercase fw-semibold">Total Revenue</small>
                <h3 class="fw-bold text-success mt-1 mb-0">RM <?= number_format($totalRevenue, 2) ?></h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted text-uppercase fw-semibold">Total Orders</small>
                <h3 class="fw-bold mt-1 mb-0"><?= $totalOrders ?></h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted text-uppercase fw-semibold">Active Kitchen Queue</small>
                <h3 class="fw-bold text-warning mt-1 mb-0"><?= $pendingOrders ?></h3>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card border-0 shadow-sm p-3">
                <small class="text-muted text-uppercase fw-semibold">Available Menu Items</small>
                <h3 class="fw-bold mt-1 mb-0"><?= $activeDishes ?></h3>
            </div>
        </div>
    </div>

    <!-- Top Selling Dishes -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold py-3">Top Selling Menu Items</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Dish Name</th>
                        <th>Units Sold</th>
                        <th>Revenue Generated</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($topDishes)): ?>
                        <tr><td colspan="3" class="text-muted text-center py-4">No order data available yet.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($topDishes as $dish): ?>
                        <tr>
                            <td class="fw-semibold"><?= e($dish['name']) ?></td>
                            <td><?= (int)$dish['total_sold'] ?></td>
                            <td class="text-success fw-bold">RM <?= number_format((float)$dish['revenue'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>