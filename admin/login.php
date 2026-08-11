<?php
/**
 * admin/login.php — Officer / Admin login screen
 * Posts to api/login.php (session-based auth).
 */
require_once __DIR__ . '/../includes/auth.php';

// Already logged in? Skip straight to the dashboard.
if (is_logged_in()) {
    header('Location: ' . BASE_URL . '/admin/dashboard.php');
    exit;
}

$error = $_GET['error'] ?? '';
$msg   = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Officer Login — FUD Fire Service ODRMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
  <div class="login-wrap">
    <div class="login-card">
      <div class="text-center mb-4">
        <span class="brand-badge"><i class="bi bi-fire"></i></span>
        <h3 class="mb-1">Officer Login</h3>
        <p class="text-muted mb-0">FUD Fire Service — ODRMS Dashboard</p>
      </div>

      <?php if ($msg): ?>
        <div class="alert alert-success py-2"><?= e($msg) ?></div>
      <?php endif; ?>
      <?php if ($error): ?>
        <div class="alert alert-danger py-2"><i class="bi bi-exclamation-triangle"></i> <?= e($error) ?></div>
      <?php endif; ?>

      <form action="<?= BASE_URL ?>/api/login.php" method="post" autocomplete="off">
        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control" id="username" name="username" required autofocus>
          </div>
        </div>
        <div class="mb-4">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" required>
          </div>
        </div>
        <button type="submit" class="btn btn-fs w-100 btn-lg"><i class="bi bi-box-arrow-in-right"></i> Sign In</button>
      </form>

      <div class="text-center mt-4">
        <a href="<?= BASE_URL ?>/index.php" class="text-muted small text-decoration-none"><i class="bi bi-arrow-left"></i> Back to public site</a>
      </div>

      <div class="alert alert-light border mt-4 mb-0 small">
        <strong>Demo accounts</strong> (password: <code>Passw0rd!</code>):<br>
        <code>superadmin</code> · <code>admin</code> · <code>aisha</code>
      </div>
    </div>
  </div>
</body>
</html>
