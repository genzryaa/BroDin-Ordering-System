<?php
require_once dirname(__DIR__, 2) . '/src/Config/database.php';
$pageTitle = 'Create Account | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_customer.php';
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-1">Create Customer Account</h3>
                    <p class="text-muted mb-4">Join BroDin Ordering for fast delivery &amp; order tracking.</p>

                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger"><?= e($_SESSION['flash_error']) ?></div>
                        <?php unset($_SESSION['flash_error']); ?>
                    <?php endif; ?>

                    <form action="/brodin-ordering-system/src/Actions/auth/customer_register.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Full Name</label>
                                <input type="text" name="full_name" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Username</label>
                                <input type="text" name="username" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Email Address</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Phone Number</label>
                                <input type="text" name="phone" class="form-control" placeholder="012-3456789" required>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Delivery Address</label>
                                <textarea name="address" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Password (min 6 characters)</label>
                                <input type="password" name="password" class="form-control" minlength="6" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning w-100 fw-bold mt-4">Register Account</button>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">Already registered? <a href="login.php">Login here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>