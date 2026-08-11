<?php
/**
 * includes/header.php
 * -------------------
 * Shared <head> + public navbar for the public-facing pages.
 * Set $pageTitle before including this file.
 */
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? APP_NAME;
$active    = $active ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Federal University Dutse Fire Service — report fires, floods, gas leaks and hazards online.">
  <title><?= e($pageTitle) ?></title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <!-- Custom theme -->
  <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>
  <!-- Emergency top bar -->
  <div class="emergency-bar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
      <span><i class="bi bi-telephone-fill"></i> Emergency Hotline: <strong><?= e(EMERGENCY_HOTLINE) ?></strong></span>
      <span class="d-none d-md-inline"><i class="bi bi-geo-alt-fill"></i> Federal University Dutse, Jigawa State</span>
    </div>
  </div>

  <nav class="navbar navbar-expand-lg navbar-dark odrms-navbar sticky-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="<?= BASE_URL ?>/index.php">
        <span class="brand-badge"><i class="bi bi-fire"></i></span>
        <span class="brand-text">FUD Fire Service <small>ODRMS</small></span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navMain">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
          <li class="nav-item"><a class="nav-link <?= $active === 'home' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">Home</a></li>
          <li class="nav-item"><a class="nav-link <?= $active === 'track' ? 'active' : '' ?>" href="<?= BASE_URL ?>/track.php">Track Report</a></li>
          <li class="nav-item"><a class="nav-link <?= $active === 'help' ? 'active' : '' ?>" href="<?= BASE_URL ?>/help.php">Help</a></li>
          <li class="nav-item"><a class="nav-link <?= $active === 'admin' ? 'active' : '' ?>" href="<?= BASE_URL ?>/admin/login.php">Officer Login</a></li>
          <li class="nav-item ms-lg-2"><a class="btn btn-report" href="<?= BASE_URL ?>/report.php"><i class="bi bi-exclamation-triangle-fill"></i> Report Incident</a></li>
        </ul>
      </div>
    </div>
  </nav>
  <main>
