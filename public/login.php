<?php
require_once dirname(__DIR__) . '/src/Config/database.php';

// Redirect if already logged in
if (!empty($_SESSION['customer_id'])) {
    header('Location: customer/menu.php');
    exit;
}
if (!empty($_SESSION['manager_id'])) {
    header('Location: manager/dashboard.php');
    exit;
}

$pageTitle = 'Sign In | Bro Din Station';
$extraCss  = ['auth.css'];
require_once dirname(__DIR__) . '/views/partials/header.php';
require_once dirname(__DIR__) . '/views/partials/navbar_customer.php';
?>
<main class="container py-5 auth-wrapper">
    <div class="w-100">
        <div class="text-center mb-5">
            <h2 class="fw-bold" style="color: #b35900;">Welcome to Bro Din Station</h2>
            <p class="text-muted">Choose how you would like to continue</p>
        </div>

        <div class="row g-4 justify-content-center">
            <!-- Customer Option -->
            <div class="col-md-5 col-lg-4">
                <div class="card auth-card h-100 text-center p-4">
                    <div class="card-body d-flex flex-column">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle"
                             style="width: 72px; height: 72px; background-color: rgba(230, 169, 117, 0.25); color: #b35900;">
                            <i class="bi bi-bag-heart-fill fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Customer</h4>
                        <p class="text-muted small flex-grow-1 mb-4">
                            Browse our Western menu, customize your cart, and track your food delivery in real time.
                        </p>
                        <a href="customer/login.php" class="btn fw-bold text-dark w-100 mb-2" style="background-color: #e6a975;">
                            Continue as Customer
                        </a>
                        <small class="text-muted">
                            New here? <a href="customer/register.php" class="text-decoration-none fw-semibold" style="color: #b35900;">Create an account</a>
                        </small>
                    </div>
                </div>
            </div>

            <!-- Manager Option -->
            <div class="col-md-5 col-lg-4">
                <div class="card auth-card h-100 text-center p-4">
                    <div class="card-body d-flex flex-column">
                        <div class="mx-auto mb-3 d-flex align-items-center justify-content-center rounded-circle bg-dark text-warning"
                             style="width: 72px; height: 72px;">
                            <i class="bi bi-shop fs-2"></i>
                        </div>
                        <h4 class="fw-bold mb-2">Restaurant Manager</h4>
                        <p class="text-muted small flex-grow-1 mb-4">
                            Manage dishes, monitor daily sales analytics, and update live kitchen order statuses.
                        </p>
                        <a href="manager/login.php" class="btn btn-dark fw-bold w-100 mb-2">
                            Continue as Manager
                        </a>
                        <small class="text-muted">
                            Need staff access? <a href="manager/register.php" class="text-decoration-none fw-semibold text-dark">Register portal</a>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__) . '/views/partials/footer.php'; ?>