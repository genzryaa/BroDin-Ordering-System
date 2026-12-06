<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

if (empty($_SESSION['customer_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'redirect' => '/brodin-ordering-system/public/customer/login.php']);
    exit;
}

$action = $_POST['action'] ?? 'add';
$foodId = (int)($_POST['food_id'] ?? 0);
$qty    = max(1, (int)($_POST['qty'] ?? 1));

$_SESSION['cart'] ??= [];

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    echo json_encode(['success' => true, 'cartCount' => 0]);
    exit;
}

if ($foodId <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid item ID']);
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare('SELECT id, restaurant_id, name, price, image_path FROM food_items WHERE id = :id AND is_available = 1 LIMIT 1');
$stmt->execute(['id' => $foodId]);
$item = $stmt->fetch();

if (!$item) {
    echo json_encode(['success' => false, 'message' => 'Item not available']);
    exit;
}

switch ($action) {
    case 'add':
        if (isset($_SESSION['cart'][$foodId])) {
            $_SESSION['cart'][$foodId]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$foodId] = [
                'food_id'       => (int)$item['id'],
                'restaurant_id' => (int)$item['restaurant_id'],
                'name'          => $item['name'],
                'price'         => (float)$item['price'],
                'image'         => $item['image_path'],
                'qty'           => $qty,
            ];
        }
        break;

    case 'set':
        if (isset($_SESSION['cart'][$foodId])) {
            $_SESSION['cart'][$foodId]['qty'] = $qty;
        }
        break;

    case 'remove':
        unset($_SESSION['cart'][$foodId]);
        break;
}

$cartCount = array_sum(array_column($_SESSION['cart'], 'qty'));
$subtotal  = 0.0;
foreach ($_SESSION['cart'] as $cartItem) {
    $subtotal += $cartItem['price'] * $cartItem['qty'];
}

echo json_encode([
    'success'   => true,
    'cartCount' => $cartCount,
    'subtotal'  => number_format($subtotal, 2),
]);