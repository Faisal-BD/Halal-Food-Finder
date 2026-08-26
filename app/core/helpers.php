<?php
/**
 * Small, dependency-free helper toolkit used across Halal Food Finder:
 * output escaping, redirects, CSRF protection, flash messages and a
 * hardened image-upload routine. Loaded once from index.php.
 */

/* ------------------------------------------------------------------ *
 * Output & navigation
 * ------------------------------------------------------------------ */

/** HTML-escape any value for safe output. */
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

/** Redirect to an app path (relative to BASE_URL) and stop. */
function redirect(string $path = ''): void
{
    header('Location: ' . BASE_URL . ltrim($path, '/'));
    exit;
}

/* ------------------------------------------------------------------ *
 * CSRF protection
 * ------------------------------------------------------------------ */

/** Current CSRF token for this session (created on first use). */
function csrf_token(): string
{
    if (empty($_SESSION['_csrf']) || !is_string($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf'];
}

/** Hidden form field carrying the CSRF token. */
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

/**
 * Verify the CSRF token on a state-changing request.
 * Halts with 419 if the token is missing or invalid.
 */
function csrf_verify(): void
{
    $token = $_POST['_csrf'] ?? '';
    if (!is_string($token) || $token === '' || !hash_equals(csrf_token(), $token)) {
        http_response_code(419);
        die('Your session expired or the request could not be verified. Please go back, refresh, and try again.');
    }
}

/* ------------------------------------------------------------------ *
 * Flash messages (survive one redirect)
 * ------------------------------------------------------------------ */

/** Queue a flash message. Type is one of: success | error | info. */
function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

/** Pull and clear all queued flash messages. */
function flash_take(): array
{
    $messages = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return is_array($messages) ? $messages : [];
}

/* ------------------------------------------------------------------ *
 * Authentication guards
 * ------------------------------------------------------------------ */

function is_logged_in(): bool
{
    return isset($_SESSION['user_id']);
}

function is_admin(): bool
{
    return is_logged_in() && ($_SESSION['user_role'] ?? '') === 'admin';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash('info', 'Please log in to continue.');
        redirect('auth/login');
    }
}

/* ------------------------------------------------------------------ *
 * Secure image upload (shared by add + edit restaurant)
 * ------------------------------------------------------------------ */

/**
 * Validate and store an uploaded image.
 *
 * Security: the stored extension is derived from the file's REAL MIME type
 * (via finfo + getimagesize), never from the client-supplied filename, and
 * the saved name is randomised. Returns the new filename, or '' when no file
 * was supplied. On validation failure returns '' and sets $error.
 *
 * @param array        $file      A single $_FILES entry
 * @param string       $uploadDir Directory to store into (trailing slash)
 * @param string|null  $error     Populated with an error message on failure
 */
function save_uploaded_image(array $file, string $uploadDir, ?string &$error): string
{
    $error = null;

    $noFile = empty($file['name']) || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE;
    if ($noFile) {
        return '';
    }

    if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) {
        $error = 'Image upload failed. Please try again.';
        return '';
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        $error = 'Image must be under 5 MB.';
        return '';
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        $error = 'Invalid upload. Please try again.';
        return '';
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $error = 'Only real JPG, PNG or WEBP images are allowed.';
        return '';
    }

    if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0755, true) && !is_dir($uploadDir)) {
        $error = 'Server could not prepare the upload folder.';
        return '';
    }

    $filename = 'rest_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        $error = 'Could not save the image. Please try again.';
        return '';
    }

    return $filename;
}
