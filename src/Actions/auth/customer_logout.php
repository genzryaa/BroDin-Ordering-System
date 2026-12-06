<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';
unset($_SESSION['customer_id'], $_SESSION['customer_name'], $_SESSION['customer_address'], $_SESSION['cart']);
header('Location: ' . BASE_URL . '/public/login.php');
exit;