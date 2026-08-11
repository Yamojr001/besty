<?php
/**
 * api/get_analytics.php
 * ---------------------
 * Protected endpoint returning aggregated data for the analytics charts:
 *  - incidents by type
 *  - incidents by month (last 6 months)
 *  - status breakdown
 * Returns JSON consumed by Chart.js.
 */
require_once __DIR__ . '/../includes/auth.php';
require_login_api();

$pdo = db();

// --- Incidents by type ---
$byType = [];
$stmt = $pdo->query(
    "SELECT incident_type, COUNT(*) AS total
     FROM incident_reports
     GROUP BY incident_type
     ORDER BY total DESC"
);
foreach ($stmt->fetchAll() as $row) {
    $byType[] = [
        'label' => incident_type_label($row['incident_type']),
        'value' => (int) $row['total'],
    ];
}

// --- Incidents by month (last 6 months, chronological) ---
$byMonth = [];
$stmt = $pdo->query(
    "SELECT DATE_FORMAT(incident_datetime, '%Y-%m') AS ym,
            DATE_FORMAT(incident_datetime, '%b %Y') AS label,
            COUNT(*) AS total
     FROM incident_reports
     WHERE incident_datetime >= DATE_SUB(CURRENT_DATE(), INTERVAL 6 MONTH)
     GROUP BY ym, label
     ORDER BY ym ASC"
);
foreach ($stmt->fetchAll() as $row) {
    $byMonth[] = ['label' => $row['label'], 'value' => (int) $row['total']];
}

// --- Status breakdown ---
$byStatus = ['pending' => 0, 'in_progress' => 0, 'resolved' => 0];
$stmt = $pdo->query(
    "SELECT status, COUNT(*) AS total FROM incident_reports GROUP BY status"
);
foreach ($stmt->fetchAll() as $row) {
    $byStatus[$row['status']] = (int) $row['total'];
}

json_response([
    'ok'        => true,
    'by_type'   => $byType,
    'by_month'  => $byMonth,
    'by_status' => [
        ['label' => 'Pending',     'value' => $byStatus['pending']],
        ['label' => 'In Progress', 'value' => $byStatus['in_progress']],
        ['label' => 'Resolved',    'value' => $byStatus['resolved']],
    ],
]);
