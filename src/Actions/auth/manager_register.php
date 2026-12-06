<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/manager/register.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$fullName = trim($_POST['full_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

if ($fullName === '' || $username === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
    $_SESSION['flash_error'] = 'Please complete all fields (password minimum 6 characters).';
    header('Location: /brodin-ordering-system/public/manager/register.php');
    exit;
}

$pdo = getDB();
$check = $pdo->prepare('SELECT id FROM managers WHERE username = :u OR email = :e LIMIT 1');
$check->execute(['u' => $username, 'e' => $email]);

if ($check->fetch()) {
    $_SESSION['flash_error'] = 'Username or email is already in use.';
    header('Location: /brodin-ordering-system/public/manager/register.php');
    exit;
}

$stmt = $pdo->prepare('
    INSERT INTO managers (username, full_name, email, phone, password_hash)
    VALUES (:username, :full_name, :email, :phone, :password_hash)
');
$stmt->execute([
    'username'      => $username,
    'full_name'     => $fullName,
    'email'         => $email,
    'phone'         => $phone,
    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
]);

$_SESSION['registered_manager'] = $fullName;
header('Location: /brodin-ordering-system/public/manager/register-success.php');
exit;