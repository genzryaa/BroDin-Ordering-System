<?php
require_once dirname(__DIR__, 2) . '/src/Config/database.php';
$pageTitle = 'Manager Login | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card shadow-sm border-0">
                <div class="card-body p-4">
                    <span class="badge bg-warning text-dark mb-2">Admin &amp; Kitchen Portal</span>
                    <h3 class="fw-bold mb-1">Manager Sign In</h3>
                    <p class="text-muted mb-4">Manage your menu, track revenue, and fulfill live orders.</p>

                    <?php if (!empty($_SESSION['flash_error'])): ?>
                        <div class="alert alert-danger"><?= e($_SESSION['flash_error']) ?></div>
                        <?php unset($_SESSION['flash_error']); ?>
                    <?php endif; ?>

                    <form action="/brodin-ordering-system/src/Actions/auth/manager_login.php" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                        <div class="mb-3">
                            <label class="form-label">Username or Email</label>
                            <input type="text" name="username" class="form-control" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-dark w-100 fw-bold">Access Dashboard</button>
                    </form>

                    <div class="text-center mt-3">
                        <small class="text-muted">New restaurant partner? <a href="register.php">Register here</a></small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>