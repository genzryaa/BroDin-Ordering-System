<?php
// public/manager/menu-list.php
require_once dirname(__DIR__, 2) . '/src/Middleware/auth_manager.php';
$pdo = getDB();
$items = $pdo->query('SELECT * FROM food_items ORDER BY category, name')->fetchAll();

$pageTitle = 'Menu Management | BroDin Ordering System';
require_once dirname(__DIR__, 2) . '/views/partials/header.php';
require_once dirname(__DIR__, 2) . '/views/partials/navbar_manager.php';
?>
<main class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">Menu Management</h2>
        <a href="menu-add.php" class="btn btn-warning fw-bold"><i class="bi bi-plus-lg"></i> Add Dish</a>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= e($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <tr>
                            <td><img src="/brodin-ordering-system/public/<?= e($item['image_path']) ?>" width="56" height="42" class="rounded object-fit-cover"></td>
                            <td class="fw-semibold"><?= e($item['name']) ?></td>
                            <td><?= e($item['category']) ?></td>
                            <td>RM <?= number_format((float)$item['price'], 2) ?></td>
                            <td>
                                <span class="badge bg-<?= $item['is_available'] ? 'success' : 'secondary' ?>">
                                    <?= $item['is_available'] ? 'Available' : 'Hidden' ?>
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="menu-edit.php?id=<?= (int)$item['id'] ?>" class="btn btn-sm btn-outline-dark">Edit</a>
                                <a href="menu-delete.php?id=<?= (int)$item['id'] ?>" class="btn btn-sm btn-outline-danger">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</main>
<?php require_once dirname(__DIR__, 2) . '/views/partials/footer.php'; ?>