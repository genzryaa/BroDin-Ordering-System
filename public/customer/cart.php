<?php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_customer.php';
$cart = $_SESSION['cart'] ?? [];
$subtotal = 0.0;
foreach ($cart as $item) {
    $subtotal += $item['price'] * $item['qty'];
}

$pageTitle = 'Your Cart | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_customer.php';
?>
<main class="container py-5">
    <h2 class="fw-bold mb-4"><i class="bi bi-cart3 me-2"></i>Your Shopping Cart</h2>

    <?php if (empty($cart)): ?>
        <div class="card border-0 shadow-sm p-5 text-center">
            <h4 class="text-muted mb-3">Your cart is currently empty</h4>
            <div><a href="menu.php" class="btn btn-warning fw-bold px-4">Browse Menu</a></div>
        </div>
    <?php else: ?>
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Dish</th>
                                    <th>Price</th>
                                    <th style="width: 120px;">Qty</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cart as $item): ?>
                                    <tr>
                                        <td class="fw-semibold"><?= e($item['name']) ?></td>
                                        <td>RM <?= number_format((float)$item['price'], 2) ?></td>
                                        <td>
                                            <input type="number" min="1" max="50"
                                                   value="<?= (int)$item['qty'] ?>"
                                                   class="form-control form-control-sm cart-qty-input"
                                                   data-food-id="<?= (int)$item['food_id'] ?>">
                                        </td>
                                        <td class="fw-bold">RM <?= number_format($item['price'] * $item['qty'], 2) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-danger btn-remove-cart"
                                                    data-food-id="<?= (int)$item['food_id'] ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">Order Summary</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal</span>
                        <span class="fw-semibold">RM <span id="cart-subtotal"><?= number_format($subtotal, 2) ?></span></span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 text-muted">
                        <span>Delivery Fee</span>
                        <span>FREE</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
                        <span>Total</span>
                        <span class="text-success">RM <span id="cart-total"><?= number_format($subtotal, 2) ?></span></span>
                    </div>
                    <a href="checkout.php" class="btn btn-warning w-100 fw-bold">Proceed to Checkout</a>
                    <a href="menu.php" class="btn btn-outline-secondary w-100 mt-2">Continue Shopping</a>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>