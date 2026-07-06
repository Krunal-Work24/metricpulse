<?php
class Notification {
    public static function allByUser(int $userId): array {
        return Database::fetchAll(
            'SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 20',
            [$userId]
        );
    }

    public static function unreadCount(int $userId): int {
        $row = Database::fetch(
            'SELECT COUNT(*) AS cnt FROM notifications WHERE user_id = ? AND is_read = 0',
            [$userId]
        );
        return (int)($row['cnt'] ?? 0);
    }

    public static function markAllRead(int $userId): void {
        Database::query('UPDATE notifications SET is_read = 1 WHERE user_id = ?', [$userId]);
    }

    public static function create(int $userId, string $message, string $type = 'info'): void {
        Database::query(
            'INSERT INTO notifications (user_id, message, type) VALUES (?, ?, ?)',
            [$userId, $message, $type]
        );
    }
}
