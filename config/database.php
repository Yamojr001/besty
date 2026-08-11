<?php
/**
 * config/database.php
 * -------------------
 * Creates a single shared PDO connection using prepared-statement-safe
 * defaults. All queries in the app MUST go through this PDO instance and
 * use prepared statements to prevent SQL injection.
 */

require_once __DIR__ . '/config.php';

// --- Database credentials (XAMPP defaults) ---
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'fud_odrms');
define('DB_USER', 'root');   // default XAMPP user
define('DB_PASS', '');       // default XAMPP password is empty

/**
 * Returns a shared PDO connection (singleton).
 *
 * @return PDO
 */
function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            DB_HOST,
            DB_PORT,
            DB_NAME
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // throw on error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // assoc arrays
            PDO::ATTR_EMULATE_PREPARES   => false,                   // real prepares
        ];

        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Do not leak credentials/details to the browser
            http_response_code(500);
            die('Database connection failed. Please check config/database.php and that MySQL is running.');
        }
    }

    return $pdo;
}
