<?php
// public/manager/menu-edit.php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';
$pdo = getDB();
$stmt = $pdo->prepare('SELECT * FROM food_items WHERE id = :id LIMIT 1');
$stmt->execute(['id' => (int)($_GET['id'] ?? 0)]);
$food = $stmt->fetch();

if (!$food) {
    header('Location: menu-list.php');
    exit;
}

$pageTitle = 'Edit Food Item | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold mb-3">Edit Dish: <?= e($food['name']) ?></h3>
                <form action="/brodin-ordering-system/src/Actions/manager/store_food.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <input type="hidden" name="food_id" value="<?= (int)$food['id'] ?>">
                    <input type="hidden" name="existing_image" value="<?= e($food['image_path']) ?>">

                    <div class="mb-3">
                        <label class="form-label">Dish Name</label>
                        <input type="text" name="name" class="form-control" value="<?= e($food['name']) ?>" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <?php foreach (['Main Course', 'Snacks & Sides', 'Beverages', 'Desserts'] as $cat): ?>
                                    <option value="<?= $cat ?>" <?= $food['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price (RM)</label>
                            <input type="number" step="0.01" name="price" class="form-control" value="<?= e((string)$food['price']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"><?= e($food['description']) ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Replace Image (Optional)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="is_available" id="availCheck" <?= $food['is_available'] ? 'checked' : '' ?>>
                        <label class="form-check-label" for="availCheck">Available for ordering</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-bold">Update Dish</button>
                        <a href="menu-list.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>