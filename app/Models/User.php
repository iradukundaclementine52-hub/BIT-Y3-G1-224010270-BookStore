<?php
class User
{
    public static function find(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM users WHERE user_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function findByLogin(string $login): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM users WHERE username = ? OR email = ? LIMIT 1');
        $st->execute([$login, $login]);
        return $st->fetch() ?: null;
    }

    public static function exists(string $field, string $value, int $exceptId = 0): bool
    {
        if (!in_array($field, ['username', 'email'], true)) {
            throw new InvalidArgumentException('Bad field');
        }
        $st = Database::pdo()->prepare("SELECT COUNT(*) FROM users WHERE $field = ? AND user_id <> ?");
        $st->execute([$value, $exceptId]);
        return (int)$st->fetchColumn() > 0;
    }

    public static function create(string $username, string $email, string $password, string $role = 'customer'): int
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO users (username, email, password_hash, role) VALUES (?, ?, ?, ?)'
        );
        $st->execute([$username, $email, password_hash($password, PASSWORD_DEFAULT), $role]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function all(): array
    {
        return Database::pdo()->query(
            'SELECT u.*, (SELECT COUNT(*) FROM orders o WHERE o.customer_id = u.user_id) AS order_count
             FROM users u ORDER BY u.created_at DESC'
        )->fetchAll();
    }

    public static function update(int $id, string $username, string $email, string $role, ?string $newPassword): void
    {
        if ($newPassword !== null && $newPassword !== '') {
            $st = Database::pdo()->prepare(
                'UPDATE users SET username=?, email=?, role=?, password_hash=? WHERE user_id=?'
            );
            $st->execute([$username, $email, $role, password_hash($newPassword, PASSWORD_DEFAULT), $id]);
        } else {
            $st = Database::pdo()->prepare('UPDATE users SET username=?, email=?, role=? WHERE user_id=?');
            $st->execute([$username, $email, $role, $id]);
        }
    }

    public static function delete(int $id): void
    {
        $st = Database::pdo()->prepare('DELETE FROM users WHERE user_id = ?');
        $st->execute([$id]);
    }

    public static function count(): int
    {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM users')->fetchColumn();
    }
}
