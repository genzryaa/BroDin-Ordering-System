<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Middleware/auth_manager.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/manager/restaurant-profile.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$address = trim($_POST['address'] ?? '');

if ($name === '' || $email === '' || $phone === '' || $address === '') {
    $_SESSION['flash_error'] = 'All restaurant fields are required.';
    header('Location: /brodin-ordering-system/public/manager/restaurant-profile.php');
    exit;
}

$pdo = getDB();
$existing = $pdo->prepare('SELECT id FROM restaurants WHERE manager_id = :mid LIMIT 1');
$existing->execute(['mid' => $_SESSION['manager_id']]);
$row = $existing->fetch();

if ($row) {
    $stmt = $pdo->prepare('UPDATE restaurants SET name = :name, email = :email, phone = :phone, address = :address WHERE id = :id');
    $stmt->execute(['name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address, 'id' => $row['id']]);
} else {
    $stmt = $pdo->prepare('INSERT INTO restaurants (manager_id, name, email, phone, address) VALUES (:mid, :name, :email, :phone, :address)');
    $stmt->execute(['mid' => $_SESSION['manager_id'], 'name' => $name, 'email' => $email, 'phone' => $phone, 'address' => $address]);
}

$_SESSION['flash_success'] = 'Restaurant profile saved successfully.';
header('Location: /brodin-ordering-system/public/manager/restaurant-profile.php');
exit;