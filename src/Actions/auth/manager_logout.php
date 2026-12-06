<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/Config/database.php';
unset($_SESSION['manager_id'], $_SESSION['manager_name']);
header('Location: ' . BASE_URL . '/public/login.php');
exit;