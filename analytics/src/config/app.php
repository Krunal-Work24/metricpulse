<?php
define('APP_NAME',    'MetricPulse');
define('APP_VERSION', '1.0.0');
define('APP_URL',     getenv('APP_URL') ?: 'http://localhost');
define('APP_ENV',     getenv('APP_ENV') ?: 'development');
define('APP_DEBUG',   APP_ENV === 'development');

// ── Base path: auto-detects subfolder (e.g. /metricpulse-php) ──
// Works for: localhost/metricpulse-php/ AND yourdomain.com/
$_basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');
define('BASE_PATH', $_basePath);      // e.g. "" or "/metricpulse-php"

// Helper: generate a URL relative to the app root
function url(string $path = ''): string {
    return BASE_PATH . '/' . ltrim($path, '/');
}

// Helper: generate a public asset URL (CSS, JS, images)
function asset(string $path): string {
    return BASE_PATH . '/public/' . ltrim($path, '/');
}

// Session
define('SESSION_NAME',    'mp_session');
define('SESSION_TIMEOUT', 3600 * 24 * 7); // 7 days

// Paths
define('ROOT_PATH',   dirname(__DIR__, 2));
define('VIEW_PATH',   ROOT_PATH . '/views');
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Security
define('BCRYPT_COST', 12);
define('CSRF_TOKEN_NAME', 'mp_csrf');

// Pagination
define('PER_PAGE', 10);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params([
        'lifetime' => SESSION_TIMEOUT,
        'path'     => '/',
        'secure'   => isset($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Error handling
if (APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Helper: CSRF token
function csrf_token(): string {
    if (empty($_SESSION[CSRF_TOKEN_NAME])) {
        $_SESSION[CSRF_TOKEN_NAME] = bin2hex(random_bytes(32));
    }
    return $_SESSION[CSRF_TOKEN_NAME];
}

function csrf_field(): string {
    return '<input type="hidden" name="' . CSRF_TOKEN_NAME . '" value="' . csrf_token() . '">';
}

function csrf_verify(): bool {
    $token = $_POST[CSRF_TOKEN_NAME] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return hash_equals($_SESSION[CSRF_TOKEN_NAME] ?? '', $token);
}

// Helper: redirect (subfolder-aware)
function redirect(string $path): void {
    $url = BASE_PATH . '/' . ltrim($path, '/');
    header('Location: ' . $url);
    exit;
}

// Helper: current user
function auth(): ?array {
    return $_SESSION['user'] ?? null;
}

function isLoggedIn(): bool {
    return isset($_SESSION['user']['id']);
}

function requireAuth(): void {
    if (!isLoggedIn()) redirect('/login');
}

// Helper: sanitize output
function e(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

// Helper: JSON response
function jsonResponse(mixed $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

// Helper: flash messages
function flash(string $key, string $msg = ''): ?string {
    if ($msg) {
        $_SESSION['flash'][$key] = $msg;
        return null;
    }
    $val = $_SESSION['flash'][$key] ?? null;
    unset($_SESSION['flash'][$key]);
    return $val;
}
