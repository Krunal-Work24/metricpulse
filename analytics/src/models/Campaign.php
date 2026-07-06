<?php
class Campaign {
    public static function allByUser(int $userId, string $status = ''): array {
        $sql = 'SELECT * FROM campaigns WHERE user_id = ?';
        $params = [$userId];
        if ($status && $status !== 'all') {
            $sql .= ' AND status = ?';
            $params[] = $status;
        }
        $sql .= ' ORDER BY created_at DESC';
        return Database::fetchAll($sql, $params);
    }

    public static function findById(int $id, int $userId): ?array {
        return Database::fetch('SELECT * FROM campaigns WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public static function create(int $userId, array $data): int {
        Database::query(
            'INSERT INTO campaigns (user_id, name, platform, budget, spent, conversions, roi, status, start_date, end_date)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$userId, $data['name'], $data['platform'], $data['budget'] ?? 0,
             $data['spent'] ?? 0, $data['conversions'] ?? 0, $data['roi'] ?? 0,
             $data['status'] ?? 'draft', $data['start_date'] ?? null, $data['end_date'] ?? null]
        );
        return (int) Database::lastInsertId();
    }

    public static function update(int $id, int $userId, array $data): void {
        $sets   = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $id;
        $values[] = $userId;
        Database::query("UPDATE campaigns SET $sets WHERE id = ? AND user_id = ?", $values);
    }

    public static function delete(int $id, int $userId): void {
        Database::query('DELETE FROM campaigns WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public static function summary(int $userId): array {
        return Database::fetch(
            'SELECT SUM(budget) AS total_budget, SUM(spent) AS total_spent,
                    SUM(conversions) AS total_conversions,
                    COUNT(*) AS total_campaigns,
                    SUM(CASE WHEN status="active" THEN 1 ELSE 0 END) AS active_count
             FROM campaigns WHERE user_id = ?',
            [$userId]
        ) ?? [];
    }
}
