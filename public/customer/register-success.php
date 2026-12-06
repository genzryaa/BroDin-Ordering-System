<?php
require_once dirname(__DIR__, 2) . '/src/Config/database.php';
$name = $_SESSION['registered_name'] ?? 'Valued Customer';
unset($_SESSION['registered_name']);

$pageTitle = 'Registration Complete | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_customer.php';
?>
<main class="container py-5 text-center">
    <div class="card shadow-sm border-0 mx-auto p-5" style="max-width: 520px;">
        <div class="text-success display-3 mb-3"><i class="bi bi-check-circle-fill"></i></div>
        <h2 class="fw-bold">Welcome, <?= e($name) ?>!</h2>
        <p class="text-muted mb-4">Your BroDin Ordering account has been created successfully.</p>
        <a href="login.php" class="btn btn-warning fw-bold px-4">Proceed to Login</a>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>