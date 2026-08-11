<?php
/**
 * api/login.php
 * -------------
 * Authenticates an officer/admin. Accepts a standard POST (form) submission
 * and redirects, so it works even without JS. Uses PHP session auth.
 */
require_once __DIR__ . '/../includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . BASE_URL . '/admin/login.php');
    exit;
}

$username = clean($_POST['username'] ?? '');
$password = (string) ($_POST['password'] ?? '');

if ($username === '' || $password === '') {
    header('Location: ' . BASE_URL . '/admin/login.php?error=' . urlencode('Please enter your username and password.'));
    exit;
}

$user = attempt_login($username, $password);

if (!$user) {
    header('Location: ' . BASE_URL . '/admin/login.php?error=' . urlencode('Invalid credentials or inactive account.'));
    exit;
}

header('Location: ' . BASE_URL . '/admin/dashboard.php');
exit;
