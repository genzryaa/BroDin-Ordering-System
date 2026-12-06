<?php
// public/manager/menu-add.php (also handles menu-edit.php logic cleanly)
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';
$pageTitle = 'Add Food Item | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card border-0 shadow-sm p-4">
                <h3 class="fw-bold mb-3">Add New Dish</h3>
                <form action="/brodin-ordering-system/src/Actions/manager/store_food.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                    <div class="mb-3">
                        <label class="form-label">Dish Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Category</label>
                            <select name="category" class="form-select">
                                <option>Main Course</option>
                                <option>Snacks &amp; Sides</option>
                                <option>Beverages</option>
                                <option>Desserts</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Price (RM)</label>
                            <input type="number" step="0.01" min="0.50" name="price" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Dish Photo (JPG/PNG/WebP, max 2MB)</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" name="is_available" id="availCheck" checked>
                        <label class="form-check-label" for="availCheck">Available for immediate ordering</label>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning fw-bold">Save Dish</button>
                        <a href="menu-list.php" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>