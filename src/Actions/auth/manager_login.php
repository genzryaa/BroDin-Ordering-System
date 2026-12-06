<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/manager/login.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$pdo = getDB();
$stmt = $pdo->prepare('SELECT id, username, full_name, password_hash FROM managers WHERE username = :username OR email = :email LIMIT 1');
$stmt->execute(['username' => $username, 'email' => $username]);
$manager = $stmt->fetch();

if ($manager && password_verify($password, $manager['password_hash'])) {
    session_regenerate_id(true);
    $_SESSION['manager_id']   = $manager['id'];
    $_SESSION['manager_name'] = $manager['full_name'];

    header('Location: /brodin-ordering-system/public/manager/dashboard.php');
    exit;
}

$_SESSION['flash_error'] = 'Invalid manager credentials.';
header('Location: /brodin-ordering-system/public/manager/login.php');
exit;