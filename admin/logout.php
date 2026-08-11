<?php
/**
 * admin/logout.php — destroys the session and returns to the login page.
 */
require_once __DIR__ . '/../includes/auth.php';
logout();
header('Location: ' . BASE_URL . '/admin/login.php?msg=' . urlencode('You have been logged out.'));
exit;
