<?php
/**
 * admin/dashboard.php — Officer dashboard
 * Summary cards + filterable/searchable incident table (AJAX via get_reports.php).
 */
require_once __DIR__ . '/../includes/auth.php';
require_login();

$pdo = db();

// Summary counts for the cards
$counts = [
    'total'       => (int) $pdo->query("SELECT COUNT(*) FROM incident_reports")->fetchColumn(),
    'pending'     => (int) $pdo->query("SELECT COUNT(*) FROM incident_reports WHERE status='pending'")->fetchColumn(),
    'in_progress' => (int) $pdo->query("SELECT COUNT(*) FROM incident_reports WHERE status='in_progress'")->fetchColumn(),
    'resolved'    => (int) $pdo->query("SELECT COUNT(*) FROM incident_reports WHERE status='resolved'")->fetchColumn(),
];

// Distinct locations for the filter dropdown
$locations = $pdo->query("SELECT DISTINCT location FROM incident_reports ORDER BY location")->fetchAll(PDO::FETCH_COLUMN);

$pageTitle = 'Dashboard';
$adminActive = 'dashboard';
require __DIR__ . '/includes/admin_header.php';
?>

<!-- Summary cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon icon-ink"><i class="bi bi-clipboard-data"></i></div>
      <div class="stat-value"><?= $counts['total'] ?></div>
      <div class="stat-label">Total Reports</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon icon-red"><i class="bi bi-exclamation-circle"></i></div>
      <div class="stat-value"><?= $counts['pending'] ?></div>
      <div class="stat-label">Pending</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon icon-orange"><i class="bi bi-hourglass-split"></i></div>
      <div class="stat-value"><?= $counts['in_progress'] ?></div>
      <div class="stat-label">In Progress</div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
    <div class="stat-card">
      <div class="stat-icon icon-green"><i class="bi bi-check2-circle"></i></div>
      <div class="stat-value"><?= $counts['resolved'] ?></div>
      <div class="stat-label">Resolved</div>
    </div>
  </div>
</div>

<!-- Filters -->
<div class="card card-fs mb-3">
  <div class="card-body">
    <form id="filterForm" class="row g-2 align-items-end">
      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small mb-1">Status</label>
        <select class="form-select form-select-sm" name="status">
          <option value="">All</option>
          <option value="pending">Pending</option>
          <option value="in_progress">In Progress</option>
          <option value="resolved">Resolved</option>
        </select>
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small mb-1">Type</label>
        <select class="form-select form-select-sm" name="type">
          <option value="">All</option>
          <option value="fire">Fire</option>
          <option value="flood">Flood</option>
          <option value="gas_leak">Gas Leak</option>
          <option value="building_collapse">Building Collapse</option>
          <option value="accident">Accident</option>
          <option value="other">Other</option>
        </select>
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small mb-1">Location</label>
        <select class="form-select form-select-sm" name="location">
          <option value="">All</option>
          <?php foreach ($locations as $loc): ?>
            <option value="<?= e($loc) ?>"><?= e($loc) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small mb-1">From</label>
        <input type="date" class="form-control form-control-sm" name="date_from">
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small mb-1">To</label>
        <input type="date" class="form-control form-control-sm" name="date_to">
      </div>
      <div class="col-6 col-md-3 col-lg-2">
        <label class="form-label small mb-1">Search</label>
        <input type="search" class="form-control form-control-sm" name="search" placeholder="Ref / name / text">
      </div>
      <div class="col-12 d-flex gap-2 mt-2">
        <button type="submit" class="btn btn-fs btn-sm"><i class="bi bi-funnel"></i> Apply Filters</button>
        <button type="reset" class="btn btn-outline-secondary btn-sm" id="resetFilters">Reset</button>
        <a href="<?= BASE_URL ?>/admin/report_export.php" target="_blank" class="btn btn-outline-fs btn-sm ms-auto"><i class="bi bi-printer"></i> Print / Export</a>
      </div>
    </form>
  </div>
</div>

<!-- Reports table -->
<div class="card card-fs">
  <div class="card-header d-flex justify-content-between align-items-center">
    <span><i class="bi bi-list-ul"></i> Incident Reports</span>
    <span class="text-muted small" id="resultCount"></span>
  </div>
  <div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Reference</th>
          <th>Type</th>
          <th>Location</th>
          <th>Reporter</th>
          <th>Incident Date</th>
          <th>Officer</th>
          <th>Status</th>
          <th></th>
        </tr>
      </thead>
      <tbody id="reportsBody">
        <tr><td colspan="8" class="text-center py-5"><span class="spinner-border text-danger"></span></td></tr>
      </tbody>
    </table>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
