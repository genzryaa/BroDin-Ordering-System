<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/customer/login.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    $_SESSION['flash_error'] = 'Please enter both username and password.';
    header('Location: /brodin-ordering-system/public/customer/login.php');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare('SELECT id, username, full_name, address, password_hash FROM customers WHERE username = :username OR email = :email LIMIT 1');
$stmt->execute(['username' => $username, 'email' => $username]);
$customer = $stmt->fetch();

if ($customer && password_verify($password, $customer['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['customer_id']      = $customer['id'];
    $_SESSION['customer_name']    = $customer['full_name'];
    $_SESSION['customer_address'] = $customer['address'];

    header('Location: /brodin-ordering-system/public/customer/menu.php');
    exit;
}

$_SESSION['flash_error'] = 'Invalid username/email or password.';
header('Location: /brodin-ordering-system/public/customer/login.php');
exit;