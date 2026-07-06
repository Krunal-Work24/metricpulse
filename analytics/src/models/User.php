<?php
class User {
    public static function findByEmail(string $email): ?array {
        return Database::fetch('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public static function findById(int $id): ?array {
        return Database::fetch('SELECT id,name,email,avatar,plan,created_at FROM users WHERE id = ?', [$id]);
    }

    public static function create(string $name, string $email, string $password): int {
        $hash   = password_hash($password, PASSWORD_BCRYPT, ['cost' => BCRYPT_COST]);
        $avatar = strtoupper(substr($name, 0, 1) . (strpos($name, ' ') !== false ? substr(strstr($name, ' '), 1, 1) : ''));
        Database::query(
            'INSERT INTO users (name, email, password, avatar) VALUES (?, ?, ?, ?)',
            [$name, $email, $hash, $avatar]
        );
        return (int) Database::lastInsertId();
    }

    public static function verifyPassword(string $plain, string $hash): bool {
        return password_verify($plain, $hash);
    }

    public static function update(int $id, array $data): void {
        $sets   = implode(', ', array_map(fn($k) => "$k = ?", array_keys($data)));
        $values = array_values($data);
        $values[] = $id;
        Database::query("UPDATE users SET $sets WHERE id = ?", $values);
    }
}
