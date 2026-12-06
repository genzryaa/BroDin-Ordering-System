<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/customer/register.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$fullName = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$address  = trim($_POST['address'] ?? '');
$password = $_POST['password'] ?? '';

if ($fullName === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    $_SESSION['flash_error'] = 'Please fill in all fields properly (password minimum 6 characters).';
    header('Location: /brodin-ordering-system/public/customer/register.php');
    exit;
}

$pdo = getDB();

// Check duplicate username or email
$check = $pdo->prepare('SELECT id FROM customers WHERE username = :username OR email = :email LIMIT 1');
$check->execute(['username' => $username, 'email' => $email]);
if ($check->fetch()) {
    $_SESSION['flash_error'] = 'Username or email is already registered.';
    header('Location: /brodin-ordering-system/public/customer/register.php');
    exit;
}

$stmt = $pdo->prepare('
    INSERT INTO customers (username, full_name, email, phone, address, password_hash)
    VALUES (:username, :full_name, :email, :phone, :address, :password_hash)
');
$stmt->execute([
    'username'      => $username,
    'full_name'     => $fullName,
    'email'         => $email,
    'phone'         => $phone,
    'address'       => $address,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
]);

$_SESSION['registered_name'] = $fullName;
header('Location: /brodin-ordering-system/public/customer/register-success.php');
exit;