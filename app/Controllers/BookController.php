<?php
class BookController extends Controller
{
    public function showAction(): void
    {
        $book = Book::find((int)($_GET['id'] ?? 0));
        if (!$book) {
            $this->notFound();
        }
        $this->render('book/show', ['title' => $book['title'], 'book' => $book]);
    }

    /* ---------------- admin CRUD ---------------- */

    public function manageAction(): void
    {
        $this->requireAdmin();
        $q = trim((string)($_GET['q'] ?? ''));
        $books = Book::search($q, '', 500, 0);
        $this->render('book/manage', ['title' => 'Manage books', 'books' => $books, 'q' => $q]);
    }

    public function createAction(): void
    {
        $this->requireAdmin();
        $errors = [];
        $input = ['category' => '', 'stock' => '0'];

        if ($this->isPost()) {
            if (!csrf_valid()) {
                flash('error', 'Security check failed.');
                redirect('book/create');
            }
            [$data, $errors] = $this->validate($_POST, 0);
            $input = $_POST;
            if (!$errors) {
                Book::create($data);
                flash('success', 'Book added.');
                redirect('book/manage');
            }
        }
        $this->render('book/form', [
            'title' => 'Add book', 'book' => null, 'errors' => $errors, 'input' => $input,
            'categories' => Book::categories(),
        ]);
    }

    public function editAction(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);
        $book = Book::find($id);
        if (!$book) {
            $this->notFound();
        }
        $errors = [];
        $input = $book;

        if ($this->isPost()) {
            if (!csrf_valid()) {
                flash('error', 'Security check failed.');
                redirect('book/edit', ['id' => $id]);
            }
            [$data, $errors] = $this->validate($_POST, $id);
            $input = $_POST;
            if (!$errors) {
                Book::update($id, $data);
                flash('success', 'Book updated.');
                redirect('book/manage');
            }
        }
        $this->render('book/form', [
            'title' => 'Edit book', 'book' => $book, 'errors' => $errors, 'input' => $input,
            'categories' => Book::categories(),
        ]);
    }

    public function deleteAction(): void
    {
        $this->requireAdmin();
        $this->requirePost('book/manage');
        $id = (int)($_POST['id'] ?? 0);
        try {
            Book::delete($id);
            flash('success', 'Book deleted.');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                flash('error', 'This book appears in existing orders and cannot be deleted. Set its stock to 0 instead.');
            } else {
                throw $e;
            }
        }
        redirect('book/manage');
    }

    /** @return array{0:array,1:array} [clean data, errors] */
    private function validate(array $in, int $exceptId): array
    {
        $errors = [];
        $isbn     = trim((string)($in['isbn'] ?? ''));
        $title    = trim((string)($in['title'] ?? ''));
        $author   = trim((string)($in['author'] ?? ''));
        $category = trim((string)($in['category'] ?? ''));
        $price    = $in['price'] ?? '';
        $stock    = $in['stock'] ?? '';

        $isbnDigits = str_replace('-', '', $isbn);
        if (!preg_match('/^\d{10}(\d{3})?$/', $isbnDigits)) {
            $errors[] = 'ISBN must be 10 or 13 digits.';
        } elseif (Book::isbnExists($isbnDigits, $exceptId)) {
            $errors[] = 'A book with this ISBN already exists.';
        }
        if ($title === '' || mb_strlen($title) > 200) {
            $errors[] = 'Title is required (max 200 characters).';
        }
        if ($author === '' || mb_strlen($author) > 120) {
            $errors[] = 'Author is required (max 120 characters).';
        }
        if ($category === '' || mb_strlen($category) > 60) {
            $errors[] = 'Category is required (max 60 characters).';
        }
        if (!is_numeric($price) || (float)$price < 0 || (float)$price > 99999999) {
            $errors[] = 'Price must be a number of 0 or more.';
        }
        if (filter_var($stock, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 1000000]]) === false) {
            $errors[] = 'Stock must be a whole number of 0 or more.';
        }

        return [[
            'isbn' => $isbnDigits, 'title' => $title, 'author' => $author, 'category' => $category,
            'price' => is_numeric($price) ? round((float)$price, 2) : 0,
            'stock' => (int)$stock,
        ], $errors];
    }
}
