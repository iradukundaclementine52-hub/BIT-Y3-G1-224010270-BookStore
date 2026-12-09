<section class="card detail">
    <a href="<?= e(url('home/index')) ?>" class="muted">&larr; Back to books</a>
    <span class="tag"><?= e($book['category']) ?></span>
    <h1><?= e($book['title']) ?></h1>
    <p class="muted">by <?= e($book['author']) ?> &middot; ISBN <?= e($book['isbn']) ?></p>
    <p class="price big"><?= e(money($book['price'])) ?></p>

    <?php if ((int)$book['stock'] > 0): ?>
        <p class="stock ok"><?= (int)$book['stock'] ?> copies available</p>
        <form method="post" action="<?= e(url('cart/add')) ?>" class="inline-form">
            <?= csrf_field() ?>
            <input type="hidden" name="book_id" value="<?= (int)$book['book_id'] ?>">
            <label for="qty">Quantity</label>
            <input type="number" id="qty" name="quantity" value="1" min="1" max="<?= (int)$book['stock'] ?>" class="qty">
            <button class="btn" type="submit">Add to cart</button>
        </form>
    <?php else: ?>
        <p class="stock out">Out of stock</p>
    <?php endif; ?>
</section>
