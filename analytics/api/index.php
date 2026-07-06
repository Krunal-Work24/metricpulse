<?php
require_once __DIR__ . '/../src/config/app.php';
require_once __DIR__ . '/../src/config/database.php';
require_once __DIR__ . '/../src/models/Metric.php';
require_once __DIR__ . '/../src/models/SocialAccount.php';
require_once __DIR__ . '/../src/models/Campaign.php';
require_once __DIR__ . '/../src/models/Notification.php';

header('Content-Type: application/json');
header('X-Content-Type-Options: nosniff');

if (!isLoggedIn()) { jsonResponse(['error' => 'Unauthorised'], 401); }

$userId   = auth()['id'];
$endpoint = $_GET['endpoint'] ?? '';

switch ($endpoint) {

    case 'weekly_reach':
        $rows   = Metric::weeklyReach($userId);
        $chart  = [];
        foreach ($rows as $r) {
            $d = date('D', strtotime($r['metric_date']));
            if (!isset($chart[$d])) $chart[$d] = ['day' => $d, 'facebook' => 0, 'instagram' => 0, 'reddit' => 0, 'twitter' => 0, 'website' => 0];
            $chart[$d][$r['platform']] = (int)$r['reach'];
        }
        jsonResponse(array_values($chart));

    case 'engagement_trend':
        jsonResponse(Metric::engagementTrend($userId));

    case 'kpi_summary':
        jsonResponse(Metric::kpiSummary($userId));

    case 'social_accounts':
        jsonResponse(SocialAccount::allByUser($userId));

    case 'campaign_summary':
        jsonResponse(Campaign::summary($userId));

    case 'notifications':
        require_once __DIR__ . '/../src/models/Notification.php';
        $notifs = Notification::allByUser($userId);
        jsonResponse($notifs);

    case 'mark_notifications_read':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Notification::markAllRead($userId);
            jsonResponse(['success' => true]);
        }
        jsonResponse(['error' => 'Method not allowed'], 405);

    case 'connect_social':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $platform = $_POST['platform'] ?? '';
            $handle   = $_POST['handle']   ?? '@myaccount';
            SocialAccount::connect($userId, $platform, $handle);
            jsonResponse(['success' => true]);
        }
        jsonResponse(['error' => 'Method not allowed'], 405);

    case 'disconnect_social':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            SocialAccount::disconnect($userId, $_POST['platform'] ?? '');
            jsonResponse(['success' => true]);
        }
        jsonResponse(['error' => 'Method not allowed'], 405);

    default:
        jsonResponse(['error' => 'Unknown endpoint'], 404);
}
