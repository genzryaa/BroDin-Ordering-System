<?php
// public/manager/menu-delete.php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';
$pdo = getDB();
$stmt = $pdo->prepare('SELECT * FROM food_items WHERE id = :id LIMIT 1');
$stmt->execute(['id' => (int)($_GET['id'] ?? 0)]);
$food = $stmt->fetch();

if (!$food) {
    header('Location: menu-list.php');
    exit;
}

$pageTitle = 'Delete Dish | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-5">
    <div class="card border-0 shadow-sm mx-auto p-4 text-center" style="max-width: 480px;">
        <h4 class="fw-bold text-danger mb-2">Confirm Deletion</h4>
        <p class="text-muted">Are you sure you want to remove <strong><?= e($food['name']) ?></strong> from the menu?</p>
        <form action="/brodin-ordering-system/src/Actions/manager/destroy_food.php" method="POST" class="d-flex justify-content-center gap-2 mt-3">
            <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
            <input type="hidden" name="food_id" value="<?= (int)$food['id'] ?>">
            <button type="submit" class="btn btn-danger fw-bold">Yes, Remove Item</button>
            <a href="menu-list.php" class="btn btn-outline-secondary">Cancel</a>
        </form>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>