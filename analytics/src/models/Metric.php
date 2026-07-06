<?php
class Metric {
    public static function weeklyReach(int $userId): array {
        return Database::fetchAll(
            'SELECT platform, metric_date, reach, impressions, clicks, engagement
             FROM metrics
             WHERE user_id = ? AND metric_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
             ORDER BY metric_date ASC',
            [$userId]
        );
    }

    public static function engagementTrend(int $userId): array {
        return Database::fetchAll(
            'SELECT DATE_FORMAT(metric_date, "%b") AS month,
                    ROUND(AVG(engagement), 2) AS avg_engagement
             FROM metrics
             WHERE user_id = ? AND metric_date >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
             GROUP BY YEAR(metric_date), MONTH(metric_date)
             ORDER BY metric_date ASC',
            [$userId]
        );
    }

    public static function kpiSummary(int $userId): array {
        $current = Database::fetch(
            'SELECT SUM(reach) AS reach, SUM(impressions) AS impressions,
                    SUM(clicks) AS clicks, ROUND(AVG(engagement),2) AS engagement
             FROM metrics
             WHERE user_id = ? AND metric_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)',
            [$userId]
        ) ?? [];

        $previous = Database::fetch(
            'SELECT SUM(reach) AS reach, SUM(impressions) AS impressions,
                    SUM(clicks) AS clicks, ROUND(AVG(engagement),2) AS engagement
             FROM metrics
             WHERE user_id = ? AND metric_date BETWEEN DATE_SUB(CURDATE(), INTERVAL 14 DAY)
                                                   AND DATE_SUB(CURDATE(), INTERVAL 8 DAY)',
            [$userId]
        ) ?? [];

        $pct = fn($c, $p) => $p > 0 ? round((($c - $p) / $p) * 100, 1) : 0;

        return [
            'reach'       => ['value' => (int)($current['reach'] ?? 0),       'change' => $pct($current['reach'] ?? 0,       $previous['reach'] ?? 0)],
            'impressions' => ['value' => (int)($current['impressions'] ?? 0),  'change' => $pct($current['impressions'] ?? 0,  $previous['impressions'] ?? 0)],
            'clicks'      => ['value' => (int)($current['clicks'] ?? 0),       'change' => $pct($current['clicks'] ?? 0,       $previous['clicks'] ?? 0)],
            'engagement'  => ['value' => (float)($current['engagement'] ?? 0), 'change' => $pct($current['engagement'] ?? 0,   $previous['engagement'] ?? 0)],
        ];
    }

    public static function upsert(int $userId, string $platform, string $date, array $data): void {
        Database::query(
            'INSERT INTO metrics (user_id, platform, metric_date, reach, impressions, clicks, followers, engagement)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE
                reach=VALUES(reach), impressions=VALUES(impressions),
                clicks=VALUES(clicks), followers=VALUES(followers), engagement=VALUES(engagement)',
            [$userId, $platform, $date, $data['reach'] ?? 0, $data['impressions'] ?? 0,
             $data['clicks'] ?? 0, $data['followers'] ?? 0, $data['engagement'] ?? 0]
        );
    }
}
