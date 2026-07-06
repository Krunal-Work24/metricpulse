<?php
class DashboardController {

    public function index(): void {
        AuthMiddleware::handle();
        $user      = auth();
        $userId    = $user['id'];

        $kpis      = Metric::kpiSummary($userId);
        $weekly    = Metric::weeklyReach($userId);
        $trend     = Metric::engagementTrend($userId);
        $accounts  = SocialAccount::connected($userId);
        $posts     = Post::topPerforming($userId, 4);
        $notifCount = Notification::unreadCount($userId);

        // Build weekly chart data grouped by date+platform
        $weeklyChart = [];
        foreach ($weekly as $row) {
            $d = $row['metric_date'];
            if (!isset($weeklyChart[$d])) $weeklyChart[$d] = ['date' => $d, 'facebook' => 0, 'instagram' => 0, 'reddit' => 0, 'twitter' => 0, 'website' => 0];
            $weeklyChart[$d][$row['platform']] = (int)$row['reach'];
        }
        $weeklyChart = array_values($weeklyChart);

        require VIEW_PATH . '/layouts/app.php';
        // page content loaded inside layout
    }
}
