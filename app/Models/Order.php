<?php
class Order
{
    public const STATUSES = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];

    /**
     * Create an order from a cart [book_id => qty] inside one transaction.
     * Locks the book rows so stock cannot go negative.
     * @throws RuntimeException with a user-friendly message
     */
    public static function createFromCart(int $userId, array $cart): int
    {
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $ids = array_map('intval', array_keys($cart));
            $in = implode(',', array_fill(0, count($ids), '?'));
            $st = $pdo->prepare("SELECT book_id, title, price, stock FROM books WHERE book_id IN ($in) FOR UPDATE");
            $st->execute($ids);
            $books = [];
            foreach ($st->fetchAll() as $b) {
                $books[(int)$b['book_id']] = $b;
            }

            $total = 0.0;
            foreach ($cart as $bookId => $qty) {
                $bookId = (int)$bookId;
                $qty = (int)$qty;
                if (!isset($books[$bookId])) {
                    throw new RuntimeException('A book in your cart no longer exists.');
                }
                if ($qty < 1 || $qty > (int)$books[$bookId]['stock']) {
                    throw new RuntimeException('Not enough stock for "' . $books[$bookId]['title'] . '" (available: ' . $books[$bookId]['stock'] . ').');
                }
                $total += $qty * (float)$books[$bookId]['price'];
            }

            $pdo->prepare('INSERT INTO orders (customer_id, total, status) VALUES (?, ?, ?)')
                ->execute([$userId, $total, 'pending']);
            $orderId = (int)$pdo->lastInsertId();

            $insItem = $pdo->prepare('INSERT INTO order_items (order_id, book_id, quantity, unit_price) VALUES (?,?,?,?)');
            $decStock = $pdo->prepare('UPDATE books SET stock = stock - ? WHERE book_id = ?');
            foreach ($cart as $bookId => $qty) {
                $bookId = (int)$bookId;
                $qty = (int)$qty;
                $insItem->execute([$orderId, $bookId, $qty, $books[$bookId]['price']]);
                $decStock->execute([$qty, $bookId]);
            }

            $pdo->commit();
            return $orderId;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public static function forUser(int $userId): array
    {
        $st = Database::pdo()->prepare(
            'SELECT o.*, (SELECT COALESCE(SUM(quantity),0) FROM order_items i WHERE i.order_id = o.order_id) AS item_count
             FROM orders o WHERE o.customer_id = ? ORDER BY o.order_date DESC'
        );
        $st->execute([$userId]);
        return $st->fetchAll();
    }

    public static function all(string $status = ''): array
    {
        $sql = 'SELECT o.*, u.username,
                  (SELECT COALESCE(SUM(quantity),0) FROM order_items i WHERE i.order_id = o.order_id) AS item_count
                FROM orders o JOIN users u ON u.user_id = o.customer_id';
        $params = [];
        if ($status !== '' && in_array($status, self::STATUSES, true)) {
            $sql .= ' WHERE o.status = ?';
            $params[] = $status;
        }
        $st = Database::pdo()->prepare($sql . ' ORDER BY o.order_date DESC');
        $st->execute($params);
        return $st->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $st = Database::pdo()->prepare(
            'SELECT o.*, u.username, u.email FROM orders o JOIN users u ON u.user_id = o.customer_id WHERE o.order_id = ?'
        );
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }

    public static function items(int $orderId): array
    {
        $st = Database::pdo()->prepare(
            'SELECT i.*, b.title, b.author FROM order_items i JOIN books b ON b.book_id = i.book_id
             WHERE i.order_id = ? ORDER BY i.item_id'
        );
        $st->execute([$orderId]);
        return $st->fetchAll();
    }

    /**
     * Change status. "cancelled" is final and returns the stock to the shelves.
     * @throws RuntimeException
     */
    public static function setStatus(int $orderId, string $newStatus): void
    {
        if (!in_array($newStatus, self::STATUSES, true)) {
            throw new RuntimeException('Invalid status.');
        }
        $pdo = Database::pdo();
        $pdo->beginTransaction();
        try {
            $st = $pdo->prepare('SELECT status FROM orders WHERE order_id = ? FOR UPDATE');
            $st->execute([$orderId]);
            $old = $st->fetchColumn();
            if ($old === false) {
                throw new RuntimeException('Order not found.');
            }
            if ($old === 'cancelled' && $newStatus !== 'cancelled') {
                throw new RuntimeException('A cancelled order cannot be re-opened.');
            }
            if ($old === 'delivered' && $newStatus === 'cancelled') {
                throw new RuntimeException('A delivered order cannot be cancelled.');
            }
            if ($newStatus === 'cancelled' && $old !== 'cancelled') {
                $pdo->prepare(
                    'UPDATE books b JOIN order_items i ON i.book_id = b.book_id
                     SET b.stock = b.stock + i.quantity WHERE i.order_id = ?'
                )->execute([$orderId]);
            }
            $pdo->prepare('UPDATE orders SET status = ? WHERE order_id = ?')->execute([$newStatus, $orderId]);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    /** Only finished orders (delivered / cancelled) may be deleted. */
    public static function delete(int $orderId): void
    {
        $order = self::find($orderId);
        if (!$order) {
            throw new RuntimeException('Order not found.');
        }
        if (!in_array($order['status'], ['delivered', 'cancelled'], true)) {
            throw new RuntimeException('Only delivered or cancelled orders can be deleted. Cancel it first.');
        }
        Database::pdo()->prepare('DELETE FROM orders WHERE order_id = ?')->execute([$orderId]);
    }

    public static function stats(): array
    {
        $pdo = Database::pdo();
        return [
            'orders'  => (int)$pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
            'pending' => (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status='pending'")->fetchColumn(),
            'revenue' => (float)$pdo->query("SELECT COALESCE(SUM(total),0) FROM orders WHERE status <> 'cancelled'")->fetchColumn(),
        ];
    }
}
