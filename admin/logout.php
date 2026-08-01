<?php
/**
 * admin/logout.php
 */
require_once __DIR__ . '/../config/config.php';

unset($_SESSION['admin_id']);

header('Location: ' . APP_URL . '/admin/login.php');
exit;
