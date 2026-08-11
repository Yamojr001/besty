<?php
/**
 * admin/report_detail.php — Full detail of a single incident report.
 * Shows reporter info, images, audit trail, and a status-update form.
 */
require_once __DIR__ . '/../includes/auth.php';
require_login();

$pdo = db();
$id = (int) ($_GET['id'] ?? 0);

// Fetch the report + reporter + assigned officer
$stmt = $pdo->prepare(
    "SELECT r.*, rep.name AS reporter_name, rep.matric_or_staff_no, rep.phone, rep.email,
            u.name AS officer_name
     FROM incident_reports r
     JOIN reporters rep ON rep.id = r.reporter_id
     LEFT JOIN users u ON u.id = r.assigned_officer_id
     WHERE r.id = ? LIMIT 1"
);
$stmt->execute([$id]);
$report = $stmt->fetch();

if (!$report) {
    $pageTitle = 'Report Not Found';
    $adminActive = 'dashboard';
    require __DIR__ . '/includes/admin_header.php';
    echo '<div class="alert alert-warning">Report not found. <a href="' . BASE_URL . '/admin/dashboard.php">Back to dashboard</a>.</div>';
    require __DIR__ . '/includes/admin_footer.php';
    exit;
}

// Images
$imgStmt = $pdo->prepare("SELECT image_path FROM report_images WHERE report_id = ? ORDER BY id");
$imgStmt->execute([$id]);
$images = $imgStmt->fetchAll(PDO::FETCH_COLUMN);

// Audit trail
$logStmt = $pdo->prepare(
    "SELECT l.*, u.name AS officer_name
     FROM response_logs l
     LEFT JOIN users u ON u.id = l.officer_id
     WHERE l.report_id = ?
     ORDER BY l.created_at DESC"
);
$logStmt->execute([$id]);
$logs = $logStmt->fetchAll();

// Officers for the assignment dropdown
$officers = $pdo->query("SELECT id, name, role FROM users WHERE is_active = 1 ORDER BY name")->fetchAll();

$badge = status_badge($report['status']);
$pageTitle = 'Report ' . $report['reference_code'];
$adminActive = 'dashboard';
require __DIR__ . '/includes/admin_header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <a href="<?= BASE_URL ?>/admin/dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back to Dashboard</a>
  <a href="<?= BASE_URL ?>/admin/report_export.php?id=<?= (int) $report['id'] ?>" target="_blank" class="btn btn-sm btn-outline-fs"><i class="bi bi-printer"></i> Print / Export PDF</a>
</div>

<div class="row g-4">
  <!-- Left: details -->
  <div class="col-lg-8">
    <div class="card card-fs mb-4">
      <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-file-earmark-text"></i> <?= e($report['reference_code']) ?></span>
        <span class="badge-status <?= $badge['class'] ?>"><?= $badge['label'] ?></span>
      </div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Incident Type</dt>
          <dd class="col-sm-8"><?= e(incident_type_label($report['incident_type'])) ?></dd>
          <dt class="col-sm-4">Location</dt>
          <dd class="col-sm-8"><?= e($report['location']) ?></dd>
          <dt class="col-sm-4">Occurred At</dt>
          <dd class="col-sm-8"><?= date('d M Y, g:i A', strtotime($report['incident_datetime'])) ?></dd>
          <dt class="col-sm-4">Reported On</dt>
          <dd class="col-sm-8"><?= date('d M Y, g:i A', strtotime($report['created_at'])) ?></dd>
          <dt class="col-sm-4">Assigned Officer</dt>
          <dd class="col-sm-8"><?= $report['officer_name'] ? e($report['officer_name']) : '<span class="text-muted">Unassigned</span>' ?></dd>
          <dt class="col-sm-4">Description</dt>
          <dd class="col-sm-8"><?= nl2br(e($report['description'])) ?></dd>
        </dl>
      </div>
    </div>

    <!-- Images -->
    <div class="card card-fs mb-4">
      <div class="card-header"><i class="bi bi-images"></i> Photo Evidence (<?= count($images) ?>)</div>
      <div class="card-body">
        <?php if ($images): ?>
          <div class="preview-grid">
            <?php foreach ($images as $img): ?>
              <a href="<?= BASE_URL . '/' . e($img) ?>" target="_blank">
                <img src="<?= BASE_URL . '/' . e($img) ?>" class="thumb" alt="Incident photo">
              </a>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <p class="text-muted mb-0">No images were uploaded with this report.</p>
        <?php endif; ?>
      </div>
    </div>

    <!-- Reporter -->
    <div class="card card-fs">
      <div class="card-header"><i class="bi bi-person-badge"></i> Reporter Details</div>
      <div class="card-body">
        <dl class="row mb-0">
          <dt class="col-sm-4">Name</dt><dd class="col-sm-8"><?= e($report['reporter_name']) ?></dd>
          <dt class="col-sm-4">Matric / Staff No.</dt><dd class="col-sm-8"><?= e($report['matric_or_staff_no'] ?: '—') ?></dd>
          <dt class="col-sm-4">Phone</dt><dd class="col-sm-8"><?= e($report['phone'] ?: '—') ?></dd>
          <dt class="col-sm-4">Email</dt><dd class="col-sm-8"><?= e($report['email'] ?: '—') ?></dd>
        </dl>
      </div>
    </div>
  </div>

  <!-- Right: actions + timeline -->
  <div class="col-lg-4">
    <div class="card card-fs mb-4">
      <div class="card-header"><i class="bi bi-pencil-square"></i> Update Report</div>
      <div class="card-body">
        <div id="statusAlert" class="alert d-none py-2"></div>
        <form id="statusForm">
          <input type="hidden" name="report_id" value="<?= (int) $report['id'] ?>">
          <div class="mb-3">
            <label class="form-label">Status</label>
            <select class="form-select" name="status">
              <option value="pending"     <?= $report['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
              <option value="in_progress" <?= $report['status'] === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
              <option value="resolved"    <?= $report['status'] === 'resolved' ? 'selected' : '' ?>>Resolved</option>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Assign Officer</label>
            <select class="form-select" name="assigned_officer_id">
              <option value="">Unassigned</option>
              <?php foreach ($officers as $off): ?>
                <option value="<?= (int) $off['id'] ?>" <?= (int) $report['assigned_officer_id'] === (int) $off['id'] ? 'selected' : '' ?>>
                  <?= e($off['name']) ?> (<?= e(str_replace('_', ' ', $off['role'])) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Response Note</label>
            <textarea class="form-control" name="note" rows="3" placeholder="Action taken, findings, follow-up…"></textarea>
          </div>
          <button type="submit" class="btn btn-fs w-100" id="statusSaveBtn"><i class="bi bi-save"></i> Update Report</button>
        </form>
      </div>
    </div>

    <!-- Audit trail -->
    <div class="card card-fs">
      <div class="card-header"><i class="bi bi-clock-history"></i> Response Timeline</div>
      <div class="card-body">
        <?php if ($logs): ?>
          <ul class="list-unstyled mb-0">
            <?php foreach ($logs as $log): ?>
              <li class="border-start border-3 ps-3 pb-3 mb-2" style="border-color: var(--fs-orange) !important;">
                <div class="small text-muted"><?= date('d M Y, g:i A', strtotime($log['created_at'])) ?></div>
                <?php if ($log['status_change']): ?>
                  <div><span class="badge-status <?= status_badge($log['status_change'])['class'] ?>">Status: <?= status_badge($log['status_change'])['label'] ?></span></div>
                <?php endif; ?>
                <?php if ($log['note']): ?><div class="mt-1"><?= nl2br(e($log['note'])) ?></div><?php endif; ?>
                <div class="small text-muted mt-1">by <?= e($log['officer_name'] ?: 'System') ?></div>
              </li>
            <?php endforeach; ?>
          </ul>
        <?php else: ?>
          <p class="text-muted mb-0">No updates recorded yet.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/includes/admin_footer.php'; ?>
