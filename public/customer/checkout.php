<?php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_customer.php';
$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: menu.php');
    exit;
}

$total = 0.0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}

$pageTitle = 'Checkout | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_customer.php';
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold mb-3">Confirm Your Order</h3>

                <?php if (!empty($_SESSION['flash_error'])): ?>
                    <div class="alert alert-danger"><?= e($_SESSION['flash_error']) ?></div>
                    <?php unset($_SESSION['flash_error']); ?>
                <?php endif; ?>

                <form action="/brodin-ordering-system/src/Actions/order/place_order.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Delivery Address</label>
                        <textarea name="delivery_address" class="form-control" rows="3" required><?= e($_SESSION['customer_address'] ?? '') ?></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Select Payment Method</label>
                        <div class="list-group">
                            <label class="list-group-item d-flex gap-2">
                                <input class="form-check-input flex-shrink-0" type="radio" name="payment_method" value="COD" checked>
                                <span><strong>Cash on Delivery (COD)</strong><br><small class="text-muted">Pay cash when rider arrives</small></span>
                            </label>
                            <label class="list-group-item d-flex gap-2">
                                <input class="form-check-input flex-shrink-0" type="radio" name="payment_method" value="Online Banking">
                                <span><strong>FPX Online Banking</strong><br><small class="text-muted">Instant bank transfer</small></span>
                            </label>
                            <label class="list-group-item d-flex gap-2">
                                <input class="form-check-input flex-shrink-0" type="radio" name="payment_method" value="Credit Card">
                                <span><strong>Credit / Debit Card</strong><br><small class="text-muted">Visa / Mastercard</small></span>
                            </label>
                        </div>
                    </div>

                    <div class="alert alert-light border d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Grand Total Payable:</span>
                        <span class="fs-4 fw-bold text-success">RM <?= number_format($total, 2) ?></span>
                    </div>

                    <button type="submit" class="btn btn-warning w-100 btn-lg fw-bold">Place Order Now</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>