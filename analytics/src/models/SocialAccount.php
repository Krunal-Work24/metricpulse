<?php
class SocialAccount {
    public static function allByUser(int $userId): array {
        return Database::fetchAll(
            'SELECT * FROM social_accounts WHERE user_id = ? ORDER BY platform',
            [$userId]
        );
    }

    public static function connected(int $userId): array {
        return Database::fetchAll(
            'SELECT * FROM social_accounts WHERE user_id = ? AND connected = 1',
            [$userId]
        );
    }

    public static function connect(int $userId, string $platform, string $handle): void {
        Database::query(
            'UPDATE social_accounts SET connected=1, handle=?, synced_at=NOW() WHERE user_id=? AND platform=?',
            [$handle, $userId, $platform]
        );
    }

    public static function disconnect(int $userId, string $platform): void {
        Database::query(
            'UPDATE social_accounts SET connected=0, handle=NULL, access_token=NULL WHERE user_id=? AND platform=?',
            [$userId, $platform]
        );
    }

    public static function totalFollowers(int $userId): int {
        $row = Database::fetch(
            'SELECT SUM(followers) AS total FROM social_accounts WHERE user_id = ? AND connected = 1',
            [$userId]
        );
        return (int)($row['total'] ?? 0);
    }
}
