<?php
/**
 * print_report.php
 * -----------------------------------------------------------------------------
 * Print-friendly / exportable incident report view.
 *
 * Supports two modes:
 *   1. Single report:  print_report.php?id=123
 *   2. Filtered range: print_report.php?from=2024-01-01&to=2024-12-31&status=resolved
 *
 * The page is styled for A4 printing (window.print / "Save as PDF" from the
 * browser). No external export library is required — the browser's native
 * print dialog produces a clean PDF.
 * -----------------------------------------------------------------------------
 */

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth.php';

// Only authenticated officers may generate reports.
require_login();

$pdo = db();

$single_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$reports   = [];
$mode      = $single_id ? 'single' : 'range';

if ($mode === 'single') {
    // ---- Fetch a single report with its full detail -------------------------
    $stmt = $pdo->prepare(
        "SELECT r.*, rep.name AS reporter_name, rep.matric_or_staff_no,
                rep.phone, rep.email, u.name AS officer_name
         FROM incident_reports r
         LEFT JOIN reporters rep ON r.reporter_id = rep.id
         LEFT JOIN users u ON r.assigned_officer_id = u.id
         WHERE r.id = ?"
    );
    $stmt->execute([$single_id]);
    $report = $stmt->fetch();

    if (!$report) {
        http_response_code(404);
        exit('Report not found.');
    }
    $reports[] = $report;
} else {
    // ---- Fetch a filtered date range ----------------------------------------
    $from   = isset($_GET['from']) ? $_GET['from'] : '';
    $to     = isset($_GET['to']) ? $_GET['to'] : '';
    $status = isset($_GET['status']) ? $_GET['status'] : '';

    $sql    = "SELECT r.*, rep.name AS reporter_name, u.name AS officer_name
               FROM incident_reports r
               LEFT JOIN reporters rep ON r.reporter_id = rep.id
               LEFT JOIN users u ON r.assigned_officer_id = u.id
               WHERE 1=1";
    $params = [];

    if ($from !== '') { $sql .= " AND r.incident_datetime >= ?"; $params[] = $from . ' 00:00:00'; }
    if ($to !== '')   { $sql .= " AND r.incident_datetime <= ?"; $params[] = $to . ' 23:59:59'; }
    if (in_array($status, ['pending', 'in_progress', 'resolved'], true)) {
        $sql .= " AND r.status = ?";
        $params[] = $status;
    }
    $sql .= " ORDER BY r.incident_datetime DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $reports = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Incident Report — FUD Fire Service</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #212529; padding: 24px; }
        .report-header { border-bottom: 4px solid #b3121b; padding-bottom: 12px; margin-bottom: 24px; }
        .report-header h1 { color: #b3121b; font-size: 1.5rem; margin: 0; }
        .report-header .subtitle { color: #6c757d; font-size: .9rem; }
        .meta-label { font-weight: 600; color: #495057; }
        .badge-status { padding: .3em .6em; border-radius: 4px; font-size: .8rem; color: #fff; }
        .st-pending { background: #b3121b; }
        .st-in_progress { background: #e07b00; }
        .st-resolved { background: #1c7c3c; }
        table { width: 100%; border-collapse: collapse; }
        table th, table td { border: 1px solid #dee2e6; padding: 8px; font-size: .85rem; text-align: left; }
        table th { background: #f8f9fa; }
        .print-btn { margin-bottom: 16px; }
        @media print {
            .print-btn { display: none; }
            body { padding: 0; }
        }
    </style>
</head>
<body>
    <div class="print-btn">
        <button class="btn btn-danger" onclick="window.print()">Print / Save as PDF</button>
        <a href="dashboard.php" class="btn btn-outline-secondary">Back to Dashboard</a>
    </div>

    <div class="report-header d-flex justify-content-between align-items-center">
        <div>
            <h1>FUD Fire Service — Incident Report</h1>
            <div class="subtitle">Online Disaster Report Management System (ODRMS)</div>
        </div>
        <div class="text-end subtitle">
            Generated: <?php echo date('d M Y, H:i'); ?>
        </div>
    </div>

    <?php if ($mode === 'single'):
        $r = $reports[0];
        // Load images for the single report
        $imgStmt = $pdo->prepare("SELECT image_path FROM report_images WHERE report_id = ?");
        $imgStmt->execute([$r['id']]);
        $images = $imgStmt->fetchAll(PDO::FETCH_COLUMN);

        // Load response logs
        $logStmt = $pdo->prepare(
            "SELECT l.*, u.name AS officer_name FROM response_logs l
             LEFT JOIN users u ON l.officer_id = u.id
             WHERE l.report_id = ? ORDER BY l.created_at ASC"
        );
        $logStmt->execute([$r['id']]);
        $logs = $logStmt->fetchAll();
    ?>
        <div class="row mb-3">
            <div class="col-6 mb-2"><span class="meta-label">Reference Code:</span> <?php echo e($r['reference_code']); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Status:</span>
                <span class="badge-status st-<?php echo e($r['status']); ?>"><?php echo e(status_badge($r['status'])['label']); ?></span>
            </div>
            <div class="col-6 mb-2"><span class="meta-label">Incident Type:</span> <?php echo e(incident_type_label($r['incident_type'])); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Location:</span> <?php echo e($r['location']); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Incident Date/Time:</span> <?php echo e(date('d M Y, H:i', strtotime($r['incident_datetime']))); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Reported On:</span> <?php echo e(date('d M Y, H:i', strtotime($r['created_at']))); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Reporter:</span> <?php echo e($r['reporter_name'] ?: 'Anonymous'); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Matric/Staff No:</span> <?php echo e($r['matric_or_staff_no'] ?: '—'); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Phone:</span> <?php echo e($r['phone'] ?: '—'); ?></div>
            <div class="col-6 mb-2"><span class="meta-label">Assigned Officer:</span> <?php echo e($r['officer_name'] ?: 'Unassigned'); ?></div>
        </div>

        <div class="mb-3">
            <div class="meta-label">Description</div>
            <p><?php echo nl2br(e($r['description'])); ?></p>
        </div>

        <?php if ($logs): ?>
        <div class="mb-3">
            <div class="meta-label mb-2">Response Log</div>
            <table>
                <thead><tr><th>Date</th><th>Officer</th><th>Status Change</th><th>Note</th></tr></thead>
                <tbody>
                    <?php foreach ($logs as $log): ?>
                    <tr>
                        <td><?php echo e(date('d M Y H:i', strtotime($log['created_at']))); ?></td>
                        <td><?php echo e($log['officer_name'] ?: '—'); ?></td>
                        <td><?php echo e($log['status_change'] ? status_badge($log['status_change'])['label'] : '—'); ?></td>
                        <td><?php echo nl2br(e($log['note'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

        <?php if ($images): ?>
        <div class="mb-3">
            <div class="meta-label mb-2">Attached Evidence</div>
            <div class="row">
                <?php foreach ($images as $img): ?>
                <div class="col-4 mb-2">
                    <img src="../<?php echo e($img); ?>" alt="Incident evidence" class="img-fluid border">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

    <?php else: ?>
        <p class="subtitle mb-3">
            Summary report
            <?php
            $bits = [];
            if (!empty($_GET['from'])) $bits[] = 'from ' . e($_GET['from']);
            if (!empty($_GET['to']))   $bits[] = 'to ' . e($_GET['to']);
            if (!empty($_GET['status'])) $bits[] = 'status: ' . e(status_badge($_GET['status'])['label']);
            echo $bits ? '(' . implode(', ', $bits) . ')' : '(all records)';
            ?>
            — <?php echo count($reports); ?> record(s)
        </p>
        <table>
            <thead>
                <tr>
                    <th>Ref</th><th>Type</th><th>Location</th><th>Incident Date</th>
                    <th>Reporter</th><th>Officer</th><th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reports as $r): ?>
                <tr>
                    <td><?php echo e($r['reference_code']); ?></td>
                    <td><?php echo e(incident_type_label($r['incident_type'])); ?></td>
                    <td><?php echo e($r['location']); ?></td>
                    <td><?php echo e(date('d M Y H:i', strtotime($r['incident_datetime']))); ?></td>
                    <td><?php echo e($r['reporter_name'] ?: 'Anonymous'); ?></td>
                    <td><?php echo e($r['officer_name'] ?: '—'); ?></td>
                    <td><span class="badge-status st-<?php echo e($r['status']); ?>"><?php echo e(status_badge($r['status'])['label']); ?></span></td>
                </tr>
                <?php endforeach; ?>
                <?php if (!$reports): ?>
                <tr><td colspan="7" class="text-center">No reports match the selected filters.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>

    <footer class="mt-4 pt-3 subtitle" style="border-top:1px solid #dee2e6;">
        Federal University Dutse — Fire Service Department · Confidential incident record.
    </footer>
</body>
</html>
