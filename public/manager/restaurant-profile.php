<?php
// public/manager/restaurant-profile.php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';
$pdo = getDB();
$stmt = $pdo->prepare('SELECT * FROM restaurants WHERE manager_id = :mid LIMIT 1');
$stmt->execute(['mid' => $_SESSION['manager_id']]);
$restaurant = $stmt->fetch() ?: ['name' => '', 'email' => '', 'phone' => '', 'address' => ''];

$pageTitle = 'Restaurant Profile | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold mb-3">Restaurant Profile</h3>

                <?php if (!empty($_SESSION['flash_success'])): ?>
                    <div class="alert alert-success"><?= e($_SESSION['flash_success']) ?></div>
                    <?php unset($_SESSION['flash_success']); ?>
                <?php endif; ?>

                <form action="/brodin-ordering-system/src/Actions/manager/save_restaurant.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <div class="mb-3">
                        <label class="form-label">Restaurant Name</label>
                        <input type="text" name="name" class="form-control" value="<?= e($restaurant['name']) ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Business Email</label>
                            <input type="email" name="email" class="form-control" value="<?= e($restaurant['email']) ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Contact Phone</label>
                            <input type="text" name="phone" class="form-control" value="<?= e($restaurant['phone']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Kitchen / Outlet Address</label>
                        <textarea name="address" class="form-control" rows="3" required><?= e($restaurant['address']) ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-dark fw-bold">Save Profile</button>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>