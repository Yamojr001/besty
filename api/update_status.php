<?php
/**
 * api/update_status.php
 * ---------------------
 * Protected endpoint. Updates a report's status, optionally reassigns an
 * officer, and records a response note in response_logs (audit trail).
 * Returns JSON.
 */
require_once __DIR__ . '/../includes/auth.php';
require_login_api();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed.'], 405);
}

$user = current_user();

$reportId = (int) ($_POST['report_id'] ?? 0);
$status   = $_POST['status'] ?? '';
$note     = clean($_POST['note'] ?? '');
$officerId = isset($_POST['assigned_officer_id']) && $_POST['assigned_officer_id'] !== ''
    ? (int) $_POST['assigned_officer_id']
    : null;

$validStatus = ['pending', 'in_progress', 'resolved'];
if ($reportId <= 0 || !in_array($status, $validStatus, true)) {
    json_response(['ok' => false, 'error' => 'Invalid request.'], 422);
}

$pdo = db();

// Confirm the report exists + get current status
$stmt = $pdo->prepare('SELECT status FROM incident_reports WHERE id = ?');
$stmt->execute([$reportId]);
$current = $stmt->fetch();
if (!$current) {
    json_response(['ok' => false, 'error' => 'Report not found.'], 404);
}

// Validate officer id if provided
if ($officerId !== null) {
    $chk = $pdo->prepare('SELECT 1 FROM users WHERE id = ? AND is_active = 1');
    $chk->execute([$officerId]);
    if (!$chk->fetchColumn()) {
        json_response(['ok' => false, 'error' => 'Selected officer is invalid.'], 422);
    }
}

try {
    $pdo->beginTransaction();

    $upd = $pdo->prepare(
        'UPDATE incident_reports
         SET status = ?, assigned_officer_id = ?
         WHERE id = ?'
    );
    $upd->execute([$status, $officerId, $reportId]);

    // Record the action in the audit log
    $statusChanged = $current['status'] !== $status ? $status : null;
    if ($note !== '' || $statusChanged !== null) {
        $log = $pdo->prepare(
            'INSERT INTO response_logs (report_id, officer_id, note, status_change)
             VALUES (?, ?, ?, ?)'
        );
        $log->execute([
            $reportId,
            $user['id'],
            $note !== '' ? $note : null,
            $statusChanged,
        ]);
    }

    $pdo->commit();
    json_response(['ok' => true, 'message' => 'Report updated successfully.']);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['ok' => false, 'error' => 'Update failed. Please try again.'], 500);
}
