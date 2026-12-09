<?php
class DashboardController extends Controller
{
    public function indexAction(): void
    {
        $this->requireAdmin();
        $stats = Order::stats();
        $stats['books'] = Book::count();
        $stats['users'] = User::count();
        $this->render('dashboard/index', [
            'title' => 'Admin dashboard',
            'stats' => $stats,
            'lowStock' => Book::lowStock(5),
        ]);
    }
}
