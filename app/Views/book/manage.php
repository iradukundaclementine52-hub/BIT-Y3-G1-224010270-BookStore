<div class="page-head">
    <h1>Manage books</h1>
    <a class="btn" href="<?= e(url('book/create')) ?>">+ Add book</a>
</div>

<form class="filter-bar" method="get" action="<?= e(url('book/manage')) ?>">
    <input type="hidden" name="r" value="book/manage">
    <input type="search" name="q" value="<?= e($q) ?>" placeholder="Filter by title, author or ISBN" aria-label="Filter books">
    <button class="btn" type="submit">Filter</button>
</form>

<div class="table-wrap">
<table>
    <thead><tr><th>ID</th><th>Title</th><th>Author</th><th>ISBN</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($books as $b): ?>
        <tr>
            <td><?= (int)$b['book_id'] ?></td>
            <td><?= e($b['title']) ?></td>
            <td><?= e($b['author']) ?></td>
            <td><?= e($b['isbn']) ?></td>
            <td><?= e($b['category']) ?></td>
            <td><?= e(money($b['price'])) ?></td>
            <td><?= (int)$b['stock'] ?></td>
            <td class="actions">
                <a class="btn btn-small btn-outline" href="<?= e(url('book/edit', ['id' => $b['book_id']])) ?>">Edit</a>
                <form method="post" action="<?= e(url('book/delete')) ?>" class="inline" data-confirm="Delete this book?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$b['book_id'] ?>">
                    <button class="btn btn-small btn-danger" type="submit">Delete</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$books): ?><tr><td colspan="8" class="center">No books found.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
