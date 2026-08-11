<?php
/**
 * api/submit_report.php
 * ---------------------
 * Receives the public incident report (multipart/form-data), validates
 * everything server-side, creates the reporter + report + images inside a
 * transaction, and returns the generated reference code as JSON.
 */
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'error' => 'Method not allowed.'], 405);
}

// --- Collect + sanitize input ---
$reporterName = clean($_POST['reporter_name'] ?? '');
$matricOrStaff = clean($_POST['matric_or_staff_no'] ?? '');
$phone        = clean($_POST['phone'] ?? '');
$email        = trim($_POST['email'] ?? '');
$incidentType = clean($_POST['incident_type'] ?? '');
$location     = clean($_POST['location'] ?? '');
$description  = clean($_POST['description'] ?? '');
$datetimeRaw  = trim($_POST['incident_datetime'] ?? '');

// --- Server-side validation (never trust the client) ---
$errors = [];

if ($reporterName === '' || mb_strlen($reporterName) > 120) {
    $errors[] = 'A valid name is required.';
}
if ($phone === '' || !preg_match('/^[0-9+\s-]{7,20}$/', $phone)) {
    $errors[] = 'A valid phone number is required.';
}
if ($email !== '' && !valid_email($email)) {
    $errors[] = 'The email address is invalid.';
}

$validTypes = ['fire', 'flood', 'gas_leak', 'building_collapse', 'accident', 'other'];
if (!in_array($incidentType, $validTypes, true)) {
    $errors[] = 'Please select a valid incident type.';
}
if ($location === '') {
    $errors[] = 'Location is required.';
}
if (mb_strlen($description) < 10) {
    $errors[] = 'Description must be at least 10 characters.';
}

// Validate datetime (must parse + not be in the future)
$incidentDatetime = null;
$ts = strtotime($datetimeRaw);
if ($ts === false) {
    $errors[] = 'Invalid incident date/time.';
} elseif ($ts > time() + 60) {
    $errors[] = 'The incident date/time cannot be in the future.';
} else {
    $incidentDatetime = date('Y-m-d H:i:s', $ts);
}

if ($errors) {
    json_response(['ok' => false, 'error' => implode(' ', $errors)], 422);
}

$pdo = db();

try {
    $pdo->beginTransaction();

    // 1) Insert reporter
    $stmt = $pdo->prepare(
        'INSERT INTO reporters (name, matric_or_staff_no, phone, email)
         VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $reporterName,
        $matricOrStaff !== '' ? $matricOrStaff : null,
        $phone,
        $email !== '' ? $email : null,
    ]);
    $reporterId = (int) $pdo->lastInsertId();

    // 2) Insert incident report
    $referenceCode = generate_reference_code($pdo);
    $stmt = $pdo->prepare(
        'INSERT INTO incident_reports
            (reporter_id, reference_code, incident_type, location, description, incident_datetime, status)
         VALUES (?, ?, ?, ?, ?, ?, "pending")'
    );
    $stmt->execute([
        $reporterId,
        $referenceCode,
        $incidentType,
        $location,
        $description,
        $incidentDatetime,
    ]);
    $reportId = (int) $pdo->lastInsertId();

    // 3) Handle image uploads (throws on invalid files)
    if (!empty($_FILES['images']) && !empty($_FILES['images']['name'][0])) {
        handle_image_uploads($pdo, $reportId, $_FILES['images']);
    }

    $pdo->commit();

    json_response([
        'ok'             => true,
        'reference_code' => $referenceCode,
        'message'        => 'Report submitted successfully.',
    ]);
} catch (RuntimeException $e) {
    // Validation error from the upload handler
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['ok' => false, 'error' => $e->getMessage()], 422);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    json_response(['ok' => false, 'error' => 'Could not save your report. Please try again.'], 500);
}
