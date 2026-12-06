<?php
// Save as public/customer/payment-cod.php (and duplicate for payment-online.php with method label 'Online Payment')
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_customer.php';
$orderCode = $_SESSION['last_order_code'] ?? 'BD-000000';

$pageTitle = 'Order Confirmed | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_customer.php';
?>
<main class="container py-5 text-center">
    <div class="card border-0 shadow-sm mx-auto p-5" style="max-width: 550px;">
        <div class="text-success display-2 mb-3"><i class="bi bi-bag-check-fill"></i></div>
        <h2 class="fw-bold">Order Placed Successfully!</h2>
        <p class="text-muted">Thank you for ordering with BroDin. Your kitchen ticket has been sent.</p>
        <div class="bg-light border rounded p-3 my-3">
            <small class="text-uppercase text-muted d-block">Order Reference Code</small>
            <span class="fs-3 fw-bold text-dark"><?= e($orderCode) ?></span>
        </div>
        <div class="d-flex justify-content-center gap-2 mt-3">
            <a href="orders.php" class="btn btn-warning fw-bold">Track My Order</a>
            <a href="menu.php" class="btn btn-outline-dark">Order More</a>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>