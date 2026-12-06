<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Middleware/auth_customer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/customer/checkout.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: /brodin-ordering-system/public/customer/menu.php');
    exit;
}

$paymentMethod   = $_POST['payment_method'] ?? 'COD';
$deliveryAddress = trim($_POST['delivery_address'] ?? $_SESSION['customer_address'] ?? '');
$allowedMethods  = ['COD', 'Online Banking', 'Credit Card'];

if (!in_array($paymentMethod, $allowedMethods, true) || $deliveryAddress === '') {
    $_SESSION['flash_error'] = 'Please provide a valid delivery address and payment method.';
    header('Location: /brodin-ordering-system/public/customer/checkout.php');
    exit;
}

$pdo = getDB();

try {
    $pdo->beginTransaction();

    // Re-verify prices from database to guarantee accuracy
    $totalAmount  = 0.0;
    $restaurantId = 1;
    $verifiedItems = [];

    $stmtFood = $pdo->prepare('SELECT id, restaurant_id, price FROM food_items WHERE id = :id AND is_available = 1');
    foreach ($cart as $cartItem) {
        $stmtFood->execute(['id' => $cartItem['food_id']]);
        $dbItem = $stmtFood->fetch();
        if ($dbItem) {
            $qty = max(1, (int)$cartItem['qty']);
            $unitPrice = (float)$dbItem['price'];
            $totalAmount += $unitPrice * $qty;
            $restaurantId = (int)$dbItem['restaurant_id'];
            $verifiedItems[] = [
                'food_id'    => (int)$dbItem['id'],
                'quantity'   => $qty,
                'unit_price' => $unitPrice,
            ];
        }
    }

    if (empty($verifiedItems)) {
        throw new RuntimeException('No valid items in cart.');
    }

    $orderCode     = 'BD-' . strtoupper(substr(uniqid(), -6));
    $paymentStatus = ($paymentMethod === 'COD') ? 'Pending' : 'Paid';

    $stmtOrder = $pdo->prepare('
        INSERT INTO orders (order_code, customer_id, restaurant_id, total_amount, payment_method, payment_status, order_status, delivery_address)
        VALUES (:order_code, :customer_id, :restaurant_id, :total_amount, :payment_method, :payment_status, "Pending", :delivery_address)
    ');
    $stmtOrder->execute([
        'order_code'       => $orderCode,
        'customer_id'      => $_SESSION['customer_id'],
        'restaurant_id'    => $restaurantId,
        'total_amount'     => $totalAmount,
        'payment_method'   => $paymentMethod,
        'payment_status'   => $paymentStatus,
        'delivery_address' => $deliveryAddress,
    ]);

    $orderId = (int)$pdo->lastInsertId();

    $stmtLine = $pdo->prepare('
        INSERT INTO order_items (order_id, food_id, quantity, unit_price)
        VALUES (:order_id, :food_id, :quantity, :unit_price)
    ');
    foreach ($verifiedItems as $line) {
        $stmtLine->execute([
            'order_id'   => $orderId,
            'food_id'    => $line['food_id'],
            'quantity'   => $line['quantity'],
            'unit_price' => $line['unit_price'],
        ]);
    }

    $pdo->commit();

    // Clear cart and save last order code for confirmation page
    $_SESSION['cart'] = [];
    $_SESSION['last_order_code'] = $orderCode;

    if ($paymentMethod === 'COD') {
        header('Location: /brodin-ordering-system/public/customer/payment-cod.php');
    } else {
        header('Location: /brodin-ordering-system/public/customer/payment-online.php');
    }
    exit;
} catch (Throwable $e) {
    $pdo->rollBack();
    $_SESSION['flash_error'] = 'Could not place order. Please try again.';
    header('Location: /brodin-ordering-system/public/customer/checkout.php');
    exit;
}