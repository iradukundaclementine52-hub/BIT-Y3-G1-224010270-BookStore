<?php
/** JSON API: GET index.php?r=api/books&q=...&category=...&page=1 */
class ApiController extends Controller
{
    public function booksAction(): void
    {
        $q        = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100);
        $category = trim((string)($_GET['category'] ?? ''));
        $page     = max(1, (int)($_GET['page'] ?? 1));

        $total = Book::countSearch($q, $category);
        $pages = max(1, (int)ceil($total / PER_PAGE));
        $page  = min($page, $pages);
        $rows  = Book::search($q, $category, PER_PAGE, ($page - 1) * PER_PAGE);

        $data = array_map(fn($b) => [
            'book_id'  => (int)$b['book_id'],
            'title'    => $b['title'],
            'author'   => $b['author'],
            'isbn'     => $b['isbn'],
            'category' => $b['category'],
            'price'    => (float)$b['price'],
            'stock'    => (int)$b['stock'],
            'url'      => url('book/show', ['id' => $b['book_id']]),
        ], $rows);

        $this->json(['success' => true, 'total' => $total, 'page' => $page, 'pages' => $pages, 'data' => $data]);
    }
}
