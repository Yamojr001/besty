<?php
/**
 * api/track.php
 * -------------
 * Public status lookup by reference code. Returns a limited, safe view of
 * the report (no personal reporter data) plus the latest officer note.
 */
require_once __DIR__ . '/../includes/functions.php';

$code = strtoupper(trim($_GET['code'] ?? ''));

if ($code === '' || !preg_match('/^ODR-[A-Z0-9]{6}$/', $code)) {
    json_response(['ok' => false, 'error' => 'Enter a valid reference code (e.g. ODR-7F3K9A).'], 400);
}

$pdo = db();

$stmt = $pdo->prepare(
    'SELECT id, reference_code, incident_type, location, status, created_at
     FROM incident_reports WHERE reference_code = ? LIMIT 1'
);
$stmt->execute([$code]);
$report = $stmt->fetch();

if (!$report) {
    json_response(['ok' => false, 'error' => 'No report found for that reference code.'], 404);
}

// Latest note visible to the public
$noteStmt = $pdo->prepare(
    'SELECT note FROM response_logs
     WHERE report_id = ? AND note IS NOT NULL
     ORDER BY created_at DESC LIMIT 1'
);
$noteStmt->execute([$report['id']]);
$latestNote = $noteStmt->fetchColumn();

$badge = status_badge($report['status']);

json_response([
    'ok' => true,
    'report' => [
        'reference_code' => e($report['reference_code']),
        'type_label'     => e(incident_type_label($report['incident_type'])),
        'location'       => e($report['location']),
        'status_label'   => $badge['label'],
        'status_class'   => $badge['class'],
        'created_at'     => date('d M Y, g:i A', strtotime($report['created_at'])),
        'latest_note'    => $latestNote ? e($latestNote) : null,
    ],
]);
