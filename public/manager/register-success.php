<?php
// public/manager/register-success.php
require_once dirname(__DIR__, 2) . '/src/Config/database.php';
$name = $_SESSION['registered_manager'] ?? 'Manager';
unset($_SESSION['registered_manager']);

$pageTitle = 'Manager Registered | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-5 text-center">
    <div class="card shadow-sm border-0 mx-auto p-5" style="max-width: 520px;">
        <div class="text-success display-3 mb-3"><i class="bi bi-shield-check"></i></div>
        <h2 class="fw-bold">Account Ready, <?= e($name) ?>!</h2>
        <p class="text-muted mb-4">Log in now to configure your restaurant profile and menu items.</p>
        <a href="login.php" class="btn btn-dark fw-bold px-4">Go to Manager Login</a>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>