<?php
class Post {
    public static function topPerforming(int $userId, int $limit = 5): array {
        return Database::fetchAll(
            'SELECT * FROM posts WHERE user_id = ? AND status = "published"
             ORDER BY (likes + comments * 2 + shares * 3) DESC LIMIT ?',
            [$userId, $limit]
        );
    }

    public static function scheduled(int $userId): array {
        return Database::fetchAll(
            'SELECT * FROM posts WHERE user_id = ? AND status IN ("scheduled","draft")
             ORDER BY scheduled_at ASC',
            [$userId]
        );
    }

    public static function create(int $userId, array $data): int {
        Database::query(
            'INSERT INTO posts (user_id, platform, content, status, scheduled_at)
             VALUES (?, ?, ?, ?, ?)',
            [$userId, $data['platform'], $data['content'],
             $data['status'] ?? 'draft', $data['scheduled_at'] ?? null]
        );
        return (int) Database::lastInsertId();
    }

    public static function delete(int $id, int $userId): void {
        Database::query('DELETE FROM posts WHERE id = ? AND user_id = ?', [$id, $userId]);
    }

    public static function update(int $id, int $userId, array $data): void {
        $sets   = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $id;
        $values[] = $userId;
        Database::query("UPDATE posts SET $sets WHERE id = ? AND user_id = ?", $values);
    }
}
