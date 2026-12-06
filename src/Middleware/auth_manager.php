<?php
declare(strict_types=1);
require_once dirname(__DIR__) . '/Config/database.php';

if (empty($_SESSION['manager_id'])) {
    header('Location: ' . BASE_URL . '/public/login.php');
    exit;
}