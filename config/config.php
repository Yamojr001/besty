<?php
/**
 * config/config.php
 * -----------------
 * Global application constants and session bootstrapping.
 * Include this at the top of every PHP entry point.
 */

// --- Error reporting (turn OFF display_errors on a real production server) ---
error_reporting(E_ALL);
ini_set('display_errors', '1'); // set to '0' in production

// --- Application constants ---
define('APP_NAME', 'FUD Fire Service ODRMS');
define('EMERGENCY_HOTLINE', '0800-FUD-FIRE (0800-383-3473)');

// Base URL of the app. Adjust the folder name to match your htdocs folder.
define('BASE_URL', 'http://localhost/devyamo/besty');

// Absolute filesystem paths
define('ROOT_PATH', dirname(__DIR__));           // .../odrms
define('UPLOAD_DIR', ROOT_PATH . '/uploads');    // where images are stored
define('UPLOAD_URL', BASE_URL . '/uploads');     // public URL to images

// --- File upload rules ---
define('MAX_UPLOAD_BYTES', 3 * 1024 * 1024);     // 3 MB per file
define('MAX_UPLOAD_COUNT', 5);                   // max 5 images per report
$ALLOWED_IMAGE_TYPES = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
];

// --- Session settings (with idle timeout) ---
define('SESSION_TIMEOUT', 30 * 60); // 30 minutes idle timeout

if (session_status() === PHP_SESSION_NONE) {
    // Harden session cookies
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Enforce idle timeout
if (isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT)) {
    session_unset();
    session_destroy();
    session_start();
}
$_SESSION['last_activity'] = time();
