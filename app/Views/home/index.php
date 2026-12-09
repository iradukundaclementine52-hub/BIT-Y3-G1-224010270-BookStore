<section class="hero">
    <h1>Find your next favourite book</h1>
    <p>Search by title, author or ISBN &mdash; results update as you type.</p>
</section>

<form class="filter-bar" method="get" action="<?= e(url('home/index')) ?>" id="searchForm">
    <input type="hidden" name="r" value="home/index">
    <input type="search" name="q" id="liveSearch" value="<?= e($q) ?>" placeholder="Search books..."
           autocomplete="off" aria-label="Search books"
           data-api="<?= e(url('api/books')) ?>">
    <select name="category" id="categoryFilter" aria-label="Category">
        <option value="">All categories</option>
        <?php foreach ($categories as $c): ?>
            <option value="<?= e($c) ?>" <?= $c === $category ? 'selected' : '' ?>><?= e($c) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="submit" class="btn">Search</button>
</form>

<p class="muted" id="resultInfo"><?= (int)$total ?> book(s) found</p>

<div class="grid" id="bookGrid">
    <?php foreach ($books as $b): ?>
        <article class="book-card">
            <span class="tag"><?= e($b['category']) ?></span>
            <h3><a href="<?= e(url('book/show', ['id' => $b['book_id']])) ?>"><?= e($b['title']) ?></a></h3>
            <p class="muted">by <?= e($b['author']) ?></p>
            <p class="price"><?= e(money($b['price'])) ?></p>
            <?php if ((int)$b['stock'] > 0): ?>
                <p class="stock ok"><?= (int)$b['stock'] ?> in stock</p>
                <form method="post" action="<?= e(url('cart/add')) ?>">
                    <?= csrf_field() ?>
                    <input type="hidden" name="book_id" value="<?= (int)$b['book_id'] ?>">
                    <input type="hidden" name="quantity" value="1">
                    <button class="btn btn-block" type="submit">Add to cart</button>
                </form>
            <?php else: ?>
                <p class="stock out">Out of stock</p>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>

<?php if (!$books): ?>
    <p class="card center" id="emptyMsg">No books match your search.</p>
<?php endif; ?>

<?php if ($pages > 1): ?>
<nav class="pagination" id="pagination" aria-label="Pagination">
    <?php for ($i = 1; $i <= $pages; $i++): ?>
        <a class="<?= $i === $page ? 'active' : '' ?>"
           href="<?= e(url('home/index', ['q' => $q, 'category' => $category, 'page' => $i])) ?>"><?= $i ?></a>
    <?php endfor; ?>
</nav>
<?php endif; ?>
