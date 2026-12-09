<?php
class OrderController extends Controller
{
    public function indexAction(): void
    {
        $this->requireLogin();
        if (is_admin()) {
            $status = (string)($_GET['status'] ?? '');
            $orders = Order::all($status);
        } else {
            $status = '';
            $orders = Order::forUser((int)current_user()['id']);
        }
        $this->render('order/index', ['title' => is_admin() ? 'All orders' : 'My orders', 'orders' => $orders, 'status' => $status]);
    }

    public function showAction(): void
    {
        $this->requireLogin();
        $order = Order::find((int)($_GET['id'] ?? 0));
        // Customers may only see their own orders (same 404 to avoid leaking IDs)
        if (!$order || (!is_admin() && (int)$order['customer_id'] !== (int)current_user()['id'])) {
            $this->notFound();
        }
        $this->render('order/show', [
            'title' => 'Order #' . $order['order_id'],
            'order' => $order,
            'items' => Order::items((int)$order['order_id']),
        ]);
    }

    /** Customer cancels own pending order. */
    public function cancelAction(): void
    {
        $this->requireLogin();
        $this->requirePost('order/index');
        $id = (int)($_POST['id'] ?? 0);
        $order = Order::find($id);
        if (!$order || (!is_admin() && (int)$order['customer_id'] !== (int)current_user()['id'])) {
            $this->notFound();
        }
        if (!is_admin() && $order['status'] !== 'pending') {
            flash('error', 'Only pending orders can be cancelled.');
            redirect('order/show', ['id' => $id]);
        }
        try {
            Order::setStatus($id, 'cancelled');
            flash('success', 'Order #' . $id . ' cancelled and stock restored.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('order/show', ['id' => $id]);
    }

    public function statusAction(): void
    {
        $this->requireAdmin();
        $this->requirePost('order/index');
        $id = (int)($_POST['id'] ?? 0);
        try {
            Order::setStatus($id, (string)($_POST['status'] ?? ''));
            flash('success', 'Order #' . $id . ' status updated.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
        }
        redirect('order/show', ['id' => $id]);
    }

    public function deleteAction(): void
    {
        $this->requireAdmin();
        $this->requirePost('order/index');
        $id = (int)($_POST['id'] ?? 0);
        try {
            Order::delete($id);
            flash('success', 'Order #' . $id . ' deleted.');
        } catch (RuntimeException $e) {
            flash('error', $e->getMessage());
            redirect('order/show', ['id' => $id]);
        }
        redirect('order/index');
    }
}
