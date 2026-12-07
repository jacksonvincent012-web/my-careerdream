<?php
/**
 * Read published site content (testimonials and scholarships) from the database.
 *
 * Returns null when the database or table is unavailable, so public pages can
 * fall back to the bundled sample data instead of showing an error.
 */
function contentPdo(): PDO
{
    $host = defined('DB_HOST') ? DB_HOST : (getenv('DB_HOST') ?: 'localhost');
    $name = defined('DB_NAME') ? DB_NAME : (getenv('DB_NAME') ?: 'mycareerdream');
    $user = defined('DB_USER') ? DB_USER : (getenv('DB_USER') ?: 'root');
    $pass = defined('DB_PASS') ? DB_PASS : (getenv('DB_PASS') ?: '');

    return new PDO(
        'mysql:host=' . $host . ';dbname=' . $name . ';charset=utf8mb4',
        $user,
        $pass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
}

function loadPublished(string $table): ?array
{
    $orders = [
        'testimonials' => 'testimonial_id',
        'scholarships' => 'scholarship_id',
    ];
    if (!isset($orders[$table])) {
        return null;
    }

    try {
        $conn = contentPdo();
        return $conn->query(
            "SELECT * FROM $table WHERE status = 'published' ORDER BY sort_order, {$orders[$table]}"
        )->fetchAll();
    } catch (Throwable $e) {
        return null;
    }
}

/**
 * Validate an image reference entered by an admin.
 * Accepts a local images/... path or an https URL; returns null when invalid.
 */
function cleanImageRef(?string $value): ?string
{
    $value = trim((string)$value);
    if ($value === '') {
        return '';
    }
    if (strlen($value) > 255) {
        return null;
    }
    if (preg_match('#^https?://#i', $value)) {
        return filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
    }
    if (preg_match('#^images/[A-Za-z0-9._/-]+$#', $value)) {
        return $value;
    }
    return null;
}

/**
 * Validate a link entered by an admin. Returns the URL, or null when invalid.
 */
function cleanLink(?string $value): ?string
{
    $value = trim((string)$value);
    if ($value === '') {
        return '';
    }
    if (strlen($value) > 255) {
        return null;
    }
    return filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
}
