<?php
/**
 * index.php — Public landing page
 * Shows the hero, emergency hotline, CTA, and live incident statistics.
 */
require_once __DIR__ . '/includes/functions.php';

// Pull live stats for the "trust" section
$pdo = db();

$totalResolvedThisMonth = (int) $pdo->query(
    "SELECT COUNT(*) FROM incident_reports
     WHERE status = 'resolved'
       AND MONTH(updated_at) = MONTH(CURRENT_DATE())
       AND YEAR(updated_at) = YEAR(CURRENT_DATE())"
)->fetchColumn();

$totalReports  = (int) $pdo->query("SELECT COUNT(*) FROM incident_reports")->fetchColumn();
$totalResolved = (int) $pdo->query("SELECT COUNT(*) FROM incident_reports WHERE status='resolved'")->fetchColumn();
$totalActive   = (int) $pdo->query("SELECT COUNT(*) FROM incident_reports WHERE status<>'resolved'")->fetchColumn();

$pageTitle = 'FUD Fire Service — Online Disaster Report Management System';
$active = 'home';
require __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <span class="badge bg-light text-danger mb-3 px-3 py-2"><i class="bi bi-shield-fill-check"></i> Official University Emergency Portal</span>
    <h1 class="fw-bold mb-3 text-balance">Report Fires, Floods &amp; Hazards on Campus — Instantly.</h1>
    <p class="lead mb-4">
      The Federal University Dutse Fire Service Department&apos;s digital reporting system.
      File an incident with photo evidence, get a tracking code, and let our officers respond fast.
    </p>
    <div class="d-flex flex-wrap gap-3">
      <a href="<?= BASE_URL ?>/report.php" class="btn btn-report btn-lg"><i class="bi bi-exclamation-triangle-fill"></i> Report an Incident</a>
      <a href="<?= BASE_URL ?>/track.php" class="btn btn-outline-light btn-lg"><i class="bi bi-search"></i> Track a Report</a>
    </div>
    <p class="mt-4 mb-0"><i class="bi bi-telephone-fill text-warning"></i> In a life-threatening emergency call <strong><?= e(EMERGENCY_HOTLINE) ?></strong></p>
  </div>
</section>

<!-- LIVE STATS -->
<section class="section">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="text-balance">Keeping Our Campus Safe</h2>
      <p class="text-muted"><strong><?= $totalResolvedThisMonth ?></strong> incidents resolved this month by our response teams.</p>
    </div>
    <div class="row g-4">
      <div class="col-6 col-lg-3">
        <div class="stat-card text-center">
          <div class="stat-icon icon-ink mx-auto"><i class="bi bi-clipboard-data"></i></div>
          <div class="stat-value"><?= $totalReports ?></div>
          <div class="stat-label">Total Reports Filed</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card text-center">
          <div class="stat-icon icon-green mx-auto"><i class="bi bi-check2-circle"></i></div>
          <div class="stat-value"><?= $totalResolved ?></div>
          <div class="stat-label">Incidents Resolved</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card text-center">
          <div class="stat-icon icon-orange mx-auto"><i class="bi bi-hourglass-split"></i></div>
          <div class="stat-value"><?= $totalActive ?></div>
          <div class="stat-label">Active Cases</div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="stat-card text-center">
          <div class="stat-icon icon-red mx-auto"><i class="bi bi-clock-history"></i></div>
          <div class="stat-value">24/7</div>
          <div class="stat-label">Response Availability</div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HOW IT WORKS -->
<section class="section pt-0">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="text-balance">How It Works</h2>
      <p class="text-muted">Three simple steps to get help fast.</p>
    </div>
    <div class="row g-4">
      <div class="col-md-4">
        <div class="card-fs h-100 p-4">
          <div class="feature-icon"><i class="bi bi-pencil-square"></i></div>
          <h5>1. File a Report</h5>
          <p class="text-muted mb-0">Fill the form with the incident type, campus location, description and upload photos as evidence.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-fs h-100 p-4">
          <div class="feature-icon"><i class="bi bi-upc-scan"></i></div>
          <h5>2. Get a Tracking Code</h5>
          <p class="text-muted mb-0">You&apos;ll receive a unique reference code to follow your report&apos;s status any time.</p>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card-fs h-100 p-4">
          <div class="feature-icon"><i class="bi bi-truck"></i></div>
          <h5>3. Officers Respond</h5>
          <p class="text-muted mb-0">Fire officers are notified, assess the case, and update the status until it&apos;s resolved.</p>
        </div>
      </div>
    </div>
    <div class="text-center mt-5">
      <a href="<?= BASE_URL ?>/report.php" class="btn btn-fs btn-lg px-4"><i class="bi bi-fire"></i> Report an Incident Now</a>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
