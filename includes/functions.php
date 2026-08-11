<?php
/**
 * includes/functions.php
 * ----------------------
 * Reusable helper functions shared across the app: input sanitization,
 * validation, reference-code generation, JSON responses, and image handling.
 */

require_once __DIR__ . '/../config/database.php';

/**
 * Escape a string for safe HTML output (prevents XSS).
 */
function e(?string $value): string
{
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Trim + strip tags from raw user input for storage.
 * (Output is still escaped with e() when rendered.)
 */
function clean(?string $value): string
{
    return trim(strip_tags((string) $value));
}

/**
 * Validate an email address; returns the normalized email or null.
 */
function valid_email(?string $email): ?string
{
    $email = trim((string) $email);
    return filter_var($email, FILTER_VALIDATE_EMAIL) ? $email : null;
}

/**
 * Send a JSON response and stop execution.
 *
 * @param array $data
 * @param int   $status HTTP status code
 */
function json_response(array $data, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

/**
 * Generate a unique human-friendly reference code, e.g. ODR-7F3K9A.
 */
function generate_reference_code(PDO $pdo): string
{
    do {
        $suffix = strtoupper(substr(str_shuffle('ABCDEFGHJKLMNPQRSTUVWXYZ23456789'), 0, 6));
        $code = 'ODR-' . $suffix;

        $stmt = $pdo->prepare('SELECT 1 FROM incident_reports WHERE reference_code = ?');
        $stmt->execute([$code]);
        $exists = $stmt->fetchColumn();
    } while ($exists);

    return $code;
}

/**
 * Human-readable label for an incident type stored value.
 */
function incident_type_label(string $type): string
{
    $map = [
        'fire'              => 'Fire',
        'flood'             => 'Flood',
        'gas_leak'          => 'Gas Leak',
        'building_collapse' => 'Building Collapse',
        'accident'          => 'Accident',
        'other'             => 'Other',
    ];
    return $map[$type] ?? ucfirst($type);
}

/**
 * Bootstrap badge class + label for a status value.
 */
function status_badge(string $status): array
{
    switch ($status) {
        case 'resolved':
            return ['class' => 'badge-resolved', 'label' => 'Resolved'];
        case 'in_progress':
            return ['class' => 'badge-progress', 'label' => 'In Progress'];
        case 'pending':
        default:
            return ['class' => 'badge-pending', 'label' => 'Pending'];
    }
}

/**
 * Handle multiple image uploads for a report.
 * Validates type + size, renames files safely, moves them into /uploads,
 * and inserts rows into report_images.
 *
 * @param PDO   $pdo
 * @param int   $reportId
 * @param array $files      The $_FILES['images'] array (multi-file)
 * @return array            List of saved relative paths
 * @throws RuntimeException on validation failure
 */
function handle_image_uploads(PDO $pdo, int $reportId, array $files): array
{
    global $ALLOWED_IMAGE_TYPES;

    // Ensure upload directory exists
    if (!is_dir(UPLOAD_DIR)) {
        mkdir(UPLOAD_DIR, 0755, true);
    }

    $saved = [];

    // Normalize: $files may be empty when no upload happened
    if (empty($files['name'][0])) {
        return $saved;
    }

    $count = count($files['name']);
    if ($count > MAX_UPLOAD_COUNT) {
        throw new RuntimeException('You can upload at most ' . MAX_UPLOAD_COUNT . ' images.');
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);

    for ($i = 0; $i < $count; $i++) {
        if ($files['error'][$i] === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        if ($files['error'][$i] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('An error occurred while uploading a file.');
        }
        if ($files['size'][$i] > MAX_UPLOAD_BYTES) {
            throw new RuntimeException('Each image must be smaller than 3 MB.');
        }

        // Detect the REAL MIME type (never trust the browser-provided type)
        $mime = finfo_file($finfo, $files['tmp_name'][$i]);
        if (!isset($ALLOWED_IMAGE_TYPES[$mime])) {
            throw new RuntimeException('Only JPG, PNG, and WEBP images are allowed.');
        }

        $ext = $ALLOWED_IMAGE_TYPES[$mime];

        // Safe, unpredictable filename (prevents overwrite + path traversal)
        $filename = sprintf('rpt%d_%s.%s', $reportId, bin2hex(random_bytes(8)), $ext);
        $target   = UPLOAD_DIR . '/' . $filename;

        if (!move_uploaded_file($files['tmp_name'][$i], $target)) {
            throw new RuntimeException('Failed to save an uploaded image.');
        }

        $relPath = 'uploads/' . $filename;

        $stmt = $pdo->prepare(
            'INSERT INTO report_images (report_id, image_path) VALUES (?, ?)'
        );
        $stmt->execute([$reportId, $relPath]);

        $saved[] = $relPath;
    }

    finfo_close($finfo);

    return $saved;
}
