<?php
/**
 * admin/includes/admin_header.php
 * -------------------------------
 * Shared shell for authenticated admin pages: <head>, sidebar, topbar.
 * Requires login. Set $pageTitle and $adminActive before including.
 */
require_once __DIR__ . '/../../includes/auth.php';
require_login();

$user = current_user();
$pageTitle = $pageTitle ?? 'Dashboard';
$adminActive = $adminActive ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?> — FUD Fire Service ODRMS</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="admin-body">
<script>window.ODRMS_BASE = "<?= BASE_URL ?>";</script>
<div class="d-flex">

  <!-- Sidebar -->
  <aside class="admin-sidebar d-none d-lg-block">
    <div class="brand d-flex align-items-center gap-2">
      <i class="bi bi-fire"></i> <span>FUD ODRMS</span>
    </div>
    <nav class="nav flex-column py-3">
      <a class="nav-link <?= $adminActive === 'dashboard' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/dashboard.php"><i class="bi bi-grid me-2"></i> Dashboard</a>
      <a class="nav-link <?= $adminActive === 'analytics' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/analytics.php"><i class="bi bi-bar-chart me-2"></i> Analytics</a>
      <a class="nav-link" href="<?= BASE_URL ?>/index.php" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i> View Public Site</a>
      <a class="nav-link" href="<?= BASE_URL ?>/admin/logout.php"><i class="bi bi-box-arrow-left me-2"></i> Log Out</a>
    </nav>
  </aside>

  <!-- Main column -->
  <div class="flex-grow-1 min-vw-0">
    <!-- Topbar -->
    <header class="admin-topbar d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-2">
        <!-- Mobile menu -->
        <button class="btn btn-sm btn-outline-secondary d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#mobileNav"><i class="bi bi-list"></i></button>
        <h5 class="mb-0"><?= e($pageTitle) ?></h5>
      </div>
      <div class="dropdown">
        <button class="btn btn-sm btn-light border dropdown-toggle" data-bs-toggle="dropdown">
          <i class="bi bi-person-circle"></i> <?= e($user['name']) ?>
          <span class="badge bg-secondary text-uppercase ms-1" style="font-size:.6rem;"><?= e(str_replace('_', ' ', $user['role'])) ?></span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="<?= BASE_URL ?>/admin/logout.php"><i class="bi bi-box-arrow-left"></i> Log Out</a></li>
        </ul>
      </div>
    </header>

    <!-- Mobile offcanvas nav -->
    <div class="offcanvas offcanvas-start admin-sidebar text-white" tabindex="-1" id="mobileNav">
      <div class="offcanvas-header">
        <h5 class="offcanvas-title"><i class="bi bi-fire"></i> FUD ODRMS</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
      </div>
      <div class="offcanvas-body p-0">
        <nav class="nav flex-column">
          <a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard.php"><i class="bi bi-grid me-2"></i> Dashboard</a>
          <a class="nav-link" href="<?= BASE_URL ?>/admin/analytics.php"><i class="bi bi-bar-chart me-2"></i> Analytics</a>
          <a class="nav-link" href="<?= BASE_URL ?>/index.php" target="_blank"><i class="bi bi-box-arrow-up-right me-2"></i> Public Site</a>
          <a class="nav-link" href="<?= BASE_URL ?>/admin/logout.php"><i class="bi bi-box-arrow-left me-2"></i> Log Out</a>
        </nav>
      </div>
    </div>

    <div class="p-3 p-md-4">
