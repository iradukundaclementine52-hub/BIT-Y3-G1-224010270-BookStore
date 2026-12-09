<?php
class CartController extends Controller
{
    public function indexAction(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $books = Book::findMany(array_keys($cart));
        $lines = [];
        $total = 0.0;
        foreach ($cart as $bookId => $qty) {
            if (!isset($books[$bookId])) {
                unset($_SESSION['cart'][$bookId]);
                continue;
            }
            $b = $books[$bookId];
            $sub = $qty * (float)$b['price'];
            $total += $sub;
            $lines[] = ['book' => $b, 'qty' => (int)$qty, 'subtotal' => $sub];
        }
        $this->render('cart/index', ['title' => 'Your cart', 'lines' => $lines, 'total' => $total]);
    }

    public function addAction(): void
    {
        $this->requirePost();
        $id  = (int)($_POST['book_id'] ?? 0);
        $qty = max(1, (int)($_POST['quantity'] ?? 1));
        $book = Book::find($id);

        if (!$book) {
            flash('error', 'Book not found.');
        } elseif ((int)$book['stock'] < 1) {
            flash('error', '"' . $book['title'] . '" is out of stock.');
        } else {
            $have = $_SESSION['cart'][$id] ?? 0;
            $new  = min($have + $qty, (int)$book['stock']);
            $_SESSION['cart'][$id] = $new;
            flash('success', 'Added "' . $book['title'] . '" to your cart.');
            if ($have + $qty > $new) {
                flash('info', 'Quantity limited to available stock (' . $book['stock'] . ').');
            }
        }
        redirect('cart/index');
    }

    public function updateAction(): void
    {
        $this->requirePost('cart/index');
        $id  = (int)($_POST['book_id'] ?? 0);
        $qty = (int)($_POST['quantity'] ?? 0);
        $book = Book::find($id);

        if (isset($_SESSION['cart'][$id]) && $book) {
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } else {
                $_SESSION['cart'][$id] = min($qty, (int)$book['stock']);
                if ($qty > (int)$book['stock']) {
                    flash('info', 'Quantity limited to available stock (' . $book['stock'] . ').');
                }
            }
        }
        redirect('cart/index');
    }

    public function removeAction(): void
    {
        $this->requirePost('cart/index');
        unset($_SESSION['cart'][(int)($_POST['book_id'] ?? 0)]);
        flash('success', 'Item removed.');
        redirect('cart/index');
    }

    public function checkoutAction(): void
    {
        $this->requireLogin();
        $this->requirePost('cart/index');
        $cart = $_SESSION['cart'] ?? [];
        if (!$cart) {
            flash('error', 'Your cart is empty.');
            redirect('cart/index');
        }
        try {
            $orderId = Order::createFromCart((int)current_user()['id'], $cart);
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('cart/index');
        }
        unset($_SESSION['cart']);
        flash('success', 'Order #' . $orderId . ' placed successfully (payment simulated).');
        redirect('order/show', ['id' => $orderId]);
    }
}
