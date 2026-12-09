<?php
class Book
{
    private static function filter(string $q, string $category): array
    {
        $where = [];
        $params = [];
        if ($q !== '') {
            $like = '%' . addcslashes($q, '%_\\') . '%';
            $where[] = '(title LIKE :q1 OR author LIKE :q2 OR isbn LIKE :q3)';
            $params[':q1'] = $params[':q2'] = $params[':q3'] = $like;
        }
        if ($category !== '') {
            $where[] = 'category = :cat';
            $params[':cat'] = $category;
        }
        return [$where ? 'WHERE ' . implode(' AND ', $where) : '', $params];
    }

    public static function search(string $q, string $category, int $limit, int $offset): array
    {
        [$where, $params] = self::filter($q, $category);
        $st = Database::pdo()->prepare("SELECT * FROM books $where ORDER BY title ASC LIMIT :lim OFFSET :off");
        foreach ($params as $k => $v) {
            $st->bindValue($k, $v);
        }
        $st->bindValue(':lim', $limit, PDO::PARAM_INT);
        $st->bindValue(':off', $offset, PDO::PARAM_INT);
        $st->execute();
        return $st->fetchAll();
    }

    public static function countSearch(string $q, string $category): int
    {
        [$where, $params] = self::filter($q, $category);
        $st = Database::pdo()->prepare("SELECT COUNT(*) FROM books $where");
        $st->execute($params);
        return (int)$st->fetchColumn();
    }

    public static function find(int $id): ?array
    {
        $st = Database::pdo()->prepare('SELECT * FROM books WHERE book_id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    /** @return array<int,array> keyed by book_id */
    public static function findMany(array $ids): array
    {
        $ids = array_values(array_map('intval', $ids));
        if (!$ids) {
            return [];
        }
        $in = implode(',', array_fill(0, count($ids), '?'));
        $st = Database::pdo()->prepare("SELECT * FROM books WHERE book_id IN ($in)");
        $st->execute($ids);
        $out = [];
        foreach ($st->fetchAll() as $row) {
            $out[(int)$row['book_id']] = $row;
        }
        return $out;
    }

    public static function categories(): array
    {
        return Database::pdo()->query('SELECT DISTINCT category FROM books ORDER BY category')->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function isbnExists(string $isbn, int $exceptId = 0): bool
    {
        $st = Database::pdo()->prepare('SELECT COUNT(*) FROM books WHERE isbn = ? AND book_id <> ?');
        $st->execute([$isbn, $exceptId]);
        return (int)$st->fetchColumn() > 0;
    }

    public static function create(array $d): int
    {
        $st = Database::pdo()->prepare(
            'INSERT INTO books (isbn, title, author, price, stock, category) VALUES (?,?,?,?,?,?)'
        );
        $st->execute([$d['isbn'], $d['title'], $d['author'], $d['price'], $d['stock'], $d['category']]);
        return (int)Database::pdo()->lastInsertId();
    }

    public static function update(int $id, array $d): void
    {
        $st = Database::pdo()->prepare(
            'UPDATE books SET isbn=?, title=?, author=?, price=?, stock=?, category=? WHERE book_id=?'
        );
        $st->execute([$d['isbn'], $d['title'], $d['author'], $d['price'], $d['stock'], $d['category'], $id]);
    }

    public static function delete(int $id): void
    {
        $st = Database::pdo()->prepare('DELETE FROM books WHERE book_id = ?');
        $st->execute([$id]);
    }

    public static function count(): int
    {
        return (int)Database::pdo()->query('SELECT COUNT(*) FROM books')->fetchColumn();
    }

    public static function lowStock(int $threshold = 5): array
    {
        $st = Database::pdo()->prepare('SELECT * FROM books WHERE stock <= ? ORDER BY stock ASC, title ASC LIMIT 10');
        $st->execute([$threshold]);
        return $st->fetchAll();
    }
}
