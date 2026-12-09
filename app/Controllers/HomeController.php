<?php
class HomeController extends Controller
{
    public function indexAction(): void
    {
        $q        = trim((string)($_GET['q'] ?? ''));
        $category = trim((string)($_GET['category'] ?? ''));
        $page     = max(1, (int)($_GET['page'] ?? 1));

        $total = Book::countSearch($q, $category);
        $pages = max(1, (int)ceil($total / PER_PAGE));
        $page  = min($page, $pages);
        $books = Book::search($q, $category, PER_PAGE, ($page - 1) * PER_PAGE);

        $this->render('home/index', [
            'title'      => 'Browse books',
            'books'      => $books,
            'categories' => Book::categories(),
            'q'          => $q,
            'category'   => $category,
            'page'       => $page,
            'pages'      => $pages,
            'total'      => $total,
        ]);
    }

    public function notfoundAction(): void
    {
        $this->notFound();
    }
}
