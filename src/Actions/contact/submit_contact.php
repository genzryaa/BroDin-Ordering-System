<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /brodin-ordering-system/public/contact.php');
    exit;
}

verifyCsrf($_POST['csrf_token'] ?? null);

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $subject === '' || $message === '') {
    $_SESSION['flash_error'] = 'Please complete all required fields with a valid email.';
    header('Location: /brodin-ordering-system/public/contact.php');
    exit;
}

$pdo = getDB();
$stmt = $pdo->prepare('
    INSERT INTO contact_messages (name, email, phone, subject, message)
    VALUES (:name, :email, :phone, :subject, :message)
');
$stmt->execute([
    'name'    => $name,
    'email'   => $email,
    'phone'   => $phone,
    'subject' => $subject,
    'message' => $message,
]);

$_SESSION['flash_success'] = 'Thank you! Your message has been sent to our team.';
header('Location: /brodin-ordering-system/public/contact.php');
exit;