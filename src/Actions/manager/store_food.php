<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Middleware/auth_manager.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/manager/menu-list.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$pdo = getDB();
$stmtRest = $pdo->prepare('SELECT id FROM restaurants WHERE manager_id = :mid LIMIT 1');
$stmtRest->execute(['mid' => $_SESSION['manager_id']]);
$restaurant = $stmtRest->fetch();

if (!$restaurant) {
    $_SESSION['flash_error'] = 'Please set up your restaurant profile first.';
    header('Location: /brodin-ordering-system/public/manager/restaurant-profile.php');
    exit;
}

$foodId      = (int)($_POST['food_id'] ?? 0);
$name        = trim($_POST['name'] ?? '');
$category    = $_POST['category'] ?? 'Main Course';
$price       = (float)($_POST['price'] ?? 0);
$description = trim($_POST['description'] ?? '');
$isAvailable = isset($_POST['is_available']) ? 1 : 0;
$imagePath   = trim($_POST['existing_image'] ?? 'assets/images/menu/foodimg1.jpeg');

// Handle optional image upload securely
if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $mime = mime_content_type($_FILES['image']['tmp_name']);

    if (isset($allowedTypes[$mime]) && $_FILES['image']['size'] <= 2 * 1024 * 1024) {
        $ext = $allowedTypes[$mime];
        $fileName = 'dish_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $targetDir = dirname(__DIR__, 3) . '/public/assets/images/menu/';
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $fileName)) {
            $imagePath = 'assets/images/menu/' . $fileName;
        }
    }
}

if ($name === '' || $price <= 0) {
    $_SESSION['flash_error'] = 'Dish name and a valid price are required.';
    header('Location: /brodin-ordering-system/public/manager/menu-list.php');
    exit;
}

if ($foodId > 0) {
    $stmt = $pdo->prepare('
        UPDATE food_items
        SET name = :name, category = :category, price = :price, description = :description, image_path = :image_path, is_available = :is_available
        WHERE id = :id AND restaurant_id = :rid
    ');
    $stmt->execute([
        'name'         => $name,
        'category'     => $category,
        'price'        => $price,
        'description'  => $description,
        'image_path'   => $imagePath,
        'is_available' => $isAvailable,
        'id'           => $foodId,
        'rid'          => $restaurant['id'],
    ]);
    $_SESSION['flash_success'] = 'Menu item updated successfully.';
} else {
    $stmt = $pdo->prepare('
        INSERT INTO food_items (restaurant_id, name, category, price, description, image_path, is_available)
        VALUES (:rid, :name, :category, :price, :description, :image_path, :is_available)
    ');
    $stmt->execute([
        'rid'          => $restaurant['id'],
        'name'         => $name,
        'category'     => $category,
        'price'        => $price,
        'description'  => $description,
        'image_path'   => $imagePath,
        'is_available' => $isAvailable,
    ]);
    $_SESSION['flash_success'] = 'New dish added to the menu!';
}

header('Location: /brodin-ordering-system/public/manager/menu-list.php');
exit;