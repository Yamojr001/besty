<?php
/**
 * includes/auth.php
 * -----------------
 * Session-based authentication helpers for admin/officer accounts.
 */

require_once __DIR__ . '/functions.php';

/**
 * Attempt to log a user in with username + password.
 *
 * @return array|null  The user row on success, null on failure.
 */
function attempt_login(string $username, string $password): ?array
{
    $pdo  = db();
    $stmt = $pdo->prepare(
        'SELECT id, name, username, password_hash, role, is_active
         FROM users WHERE username = ? LIMIT 1'
    );
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if (!$user || (int) $user['is_active'] !== 1) {
        return null;
    }

    if (!password_verify($password, $user['password_hash'])) {
        return null;
    }

    // Regenerate session ID on privilege change (prevents fixation)
    session_regenerate_id(true);

    $_SESSION['user'] = [
        'id'       => (int) $user['id'],
        'name'     => $user['name'],
        'username' => $user['username'],
        'role'     => $user['role'],
    ];
    $_SESSION['last_activity'] = time();

    return $user;
}

/**
 * Is a user currently logged in?
 */
function is_logged_in(): bool
{
    return !empty($_SESSION['user']);
}

/**
 * Get the current logged-in user (or null).
 */
function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

/**
 * Guard a page: redirect to login if not authenticated.
 * Use at the top of every protected admin page.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ' . BASE_URL . '/admin/login.php');
        exit;
    }
}

/**
 * Guard an API endpoint: return 401 JSON if not authenticated.
 */
function require_login_api(): void
{
    if (!is_logged_in()) {
        json_response(['ok' => false, 'error' => 'Unauthorized'], 401);
    }
}

/**
 * Log the current user out.
 */
function logout(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
}
