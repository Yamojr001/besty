<?php
/**
 * api/get_reports.php
 * -------------------
 * Protected endpoint that powers the dashboard table via AJAX.
 * Supports filtering by status, type, location, date range, and a search
 * term (reference code / reporter name / description). Returns JSON.
 */
require_once __DIR__ . '/../includes/auth.php';
require_login_api();

$pdo = db();

// --- Read + whitelist filters ---
$status   = $_GET['status']   ?? '';
$type     = $_GET['type']     ?? '';
$location = trim($_GET['location'] ?? '');
$dateFrom = trim($_GET['date_from'] ?? '');
$dateTo   = trim($_GET['date_to']   ?? '');
$search   = trim($_GET['search']    ?? '');

$where  = [];
$params = [];

$validStatus = ['pending', 'in_progress', 'resolved'];
if (in_array($status, $validStatus, true)) {
    $where[] = 'r.status = ?';
    $params[] = $status;
}

$validTypes = ['fire', 'flood', 'gas_leak', 'building_collapse', 'accident', 'other'];
if (in_array($type, $validTypes, true)) {
    $where[] = 'r.incident_type = ?';
    $params[] = $type;
}

if ($location !== '') {
    $where[] = 'r.location = ?';
    $params[] = $location;
}

// Date range on incident_datetime
if ($dateFrom !== '' && strtotime($dateFrom) !== false) {
    $where[] = 'r.incident_datetime >= ?';
    $params[] = date('Y-m-d 00:00:00', strtotime($dateFrom));
}
if ($dateTo !== '' && strtotime($dateTo) !== false) {
    $where[] = 'r.incident_datetime <= ?';
    $params[] = date('Y-m-d 23:59:59', strtotime($dateTo));
}

if ($search !== '') {
    $where[] = '(r.reference_code LIKE ? OR rep.name LIKE ? OR r.description LIKE ?)';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}

$whereSql = $where ? ('WHERE ' . implode(' AND ', $where)) : '';

$sql = "
    SELECT r.id, r.reference_code, r.incident_type, r.location, r.status,
           r.incident_datetime, r.created_at,
           rep.name AS reporter_name,
           u.name AS officer_name,
           (SELECT COUNT(*) FROM report_images ri WHERE ri.report_id = r.id) AS image_count
    FROM incident_reports r
    JOIN reporters rep ON rep.id = r.reporter_id
    LEFT JOIN users u ON u.id = r.assigned_officer_id
    $whereSql
    ORDER BY r.created_at DESC
    LIMIT 300
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$reports = array_map(function ($row) {
    $badge = status_badge($row['status']);
    return [
        'id'             => (int) $row['id'],
        'reference_code' => e($row['reference_code']),
        'type_label'     => e(incident_type_label($row['incident_type'])),
        'location'       => e($row['location']),
        'reporter_name'  => e($row['reporter_name']),
        'officer_name'   => $row['officer_name'] ? e($row['officer_name']) : null,
        'status'         => $row['status'],
        'status_label'   => $badge['label'],
        'status_class'   => $badge['class'],
        'image_count'    => (int) $row['image_count'],
        'incident_datetime' => date('d M Y, g:i A', strtotime($row['incident_datetime'])),
        'created_at'     => date('d M Y', strtotime($row['created_at'])),
    ];
}, $rows);

json_response(['ok' => true, 'count' => count($reports), 'reports' => $reports]);
