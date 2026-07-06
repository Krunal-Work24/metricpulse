<?php
// ── Autoload & bootstrap ──────────────────────────────────
require_once __DIR__ . '/src/config/app.php';
require_once __DIR__ . '/src/config/database.php';

// Models
foreach (glob(__DIR__ . '/src/models/*.php')     as $f) require_once $f;
// Middleware
foreach (glob(__DIR__ . '/src/middleware/*.php')  as $f) require_once $f;
// Controllers
foreach (glob(__DIR__ . '/src/controllers/*.php') as $f) require_once $f;

// ── Router ────────────────────────────────────────────────
$fullUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method  = $_SERVER['REQUEST_METHOD'];

// ── Strip subfolder prefix automatically ─────────────────
// Handles: localhost/metricpulse/ → strips /metricpulse
// Handles: yourdomain.com/        → strips nothing
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
if ($scriptDir && $scriptDir !== '/' && str_starts_with($fullUri, $scriptDir)) {
    $uri = substr($fullUri, strlen($scriptDir));
} else {
    $uri = $fullUri;
}

// Ensure leading slash, strip trailing slash except root
$uri = '/' . ltrim($uri, '/');
if ($uri !== '/' && str_ends_with($uri, '/')) {
    $uri = rtrim($uri, '/');
}

// ── Debug helper (remove after confirming it works) ──────
// Uncomment next line temporarily if still getting 404:
// die("URI: $uri | scriptDir: $scriptDir | fullUri: $fullUri");

// ── Instantiate controllers ───────────────────────────────
$auth      = new AuthController();
$dashboard = new DashboardController();
$campaigns = new CampaignController();
$planner   = new PlannerController();
$settings  = new SettingsController();

// ── Regex routes ──────────────────────────────────────────
$campaignDelete = preg_match('#^/campaigns/(\d+)/delete$#', $uri, $cm) ? (int)$cm[1] : null;
$campaignStatus = preg_match('#^/campaigns/(\d+)/status$#', $uri, $sm) ? (int)$sm[1] : null;
$plannerDelete  = preg_match('#^/planner/(\d+)/delete$#',   $uri, $pm) ? (int)$pm[1] : null;

// ── Dispatch ──────────────────────────────────────────────
if ($uri === '/' && $method === 'GET') {
    if (isLoggedIn()) {
        redirect('/dashboard');
    }
    require VIEW_PATH . '/pages/landing.php';

} elseif ($uri === '/login' && $method === 'GET') {
    $auth->showLogin();

} elseif ($uri === '/login' && $method === 'POST') {
    $auth->login();

} elseif ($uri === '/register' && $method === 'GET') {
    $auth->showRegister();

} elseif ($uri === '/register' && $method === 'POST') {
    $auth->register();

} elseif ($uri === '/logout') {
    $auth->logout();

} elseif ($uri === '/dashboard' && $method === 'GET') {
    $dashboard->index();

} elseif ($uri === '/campaigns' && $method === 'GET') {
    $campaigns->index();

} elseif ($uri === '/campaigns' && $method === 'POST') {
    $campaigns->store();

} elseif ($campaignDelete && $method === 'POST') {
    $campaigns->delete($campaignDelete);

} elseif ($campaignStatus && $method === 'POST') {
    $campaigns->updateStatus($campaignStatus);

} elseif ($uri === '/reports' && $method === 'GET') {
    AuthMiddleware::handle();
    $user       = auth();
    $userId     = $user['id'];
    $notifCount = Notification::unreadCount($userId);
    $page       = 'reports';
    require VIEW_PATH . '/layouts/app.php';

} elseif ($uri === '/audience' && $method === 'GET') {
    AuthMiddleware::handle();
    $user       = auth();
    $userId     = $user['id'];
    $audience   = Database::fetch(
        'SELECT * FROM audience_data WHERE user_id = ? ORDER BY snapshot_date DESC LIMIT 1',
        [$userId]
    );
    $notifCount = Notification::unreadCount($userId);
    $page       = 'audience';
    require VIEW_PATH . '/layouts/app.php';

} elseif ($uri === '/competitors' && $method === 'GET') {
    AuthMiddleware::handle();
    $user       = auth();
    $userId     = $user['id'];
    $notifCount = Notification::unreadCount($userId);
    $page       = 'competitors';
    require VIEW_PATH . '/layouts/app.php';

} elseif ($uri === '/planner' && $method === 'GET') {
    $planner->index();

} elseif ($uri === '/planner' && $method === 'POST') {
    $planner->store();

} elseif ($plannerDelete && $method === 'POST') {
    $planner->delete($plannerDelete);

} elseif ($uri === '/integrations' && $method === 'GET') {
    AuthMiddleware::handle();
    $user       = auth();
    $userId     = $user['id'];
    $accounts   = SocialAccount::allByUser($userId);
    $notifCount = Notification::unreadCount($userId);
    $page       = 'integrations';
    require VIEW_PATH . '/layouts/app.php';

} elseif ($uri === '/settings' && $method === 'GET') {
    $settings->index();

} elseif ($uri === '/settings' && $method === 'POST') {
    $settings->update();

} elseif (str_starts_with($uri, '/api/') || $uri === '/api') {
    require __DIR__ . '/api/index.php';

} else {
    http_response_code(404);
    $home = BASE_PATH . '/';
    echo '<!DOCTYPE html><html><head><title>404 – MetricPulse</title>
    <style>
      body{font-family:Inter,sans-serif;background:#07090f;color:#e8edf4;
           display:flex;align-items:center;justify-content:center;
           min-height:100vh;flex-direction:column;gap:16px;margin:0}
      h1{font-size:64px;margin:0;background:linear-gradient(90deg,#38bdf8,#a78bfa);
         -webkit-background-clip:text;-webkit-text-fill-color:transparent}
      p{color:#8896ae;font-size:16px}
      a{color:#fff;background:linear-gradient(135deg,#38bdf8,#a78bfa);
        padding:10px 28px;border-radius:8px;text-decoration:none;font-weight:700}
      code{background:#0e1420;border:1px solid #1a2540;padding:4px 10px;
           border-radius:6px;color:#38bdf8;font-size:13px}
    </style></head>
    <body>
      <h1>404</h1>
      <p>Page not found &mdash; <code>' . htmlspecialchars($uri) . '</code></p>
      <a href="' . $home . '">← Go Home</a>
    </body></html>';
}
