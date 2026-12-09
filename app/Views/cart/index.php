<h1>Your cart</h1>

<?php if (!$lines): ?>
    <section class="card center">
        <p>Your cart is empty.</p>
        <a class="btn" href="<?= e(url('home/index')) ?>">Browse books</a>
    </section>
<?php else: ?>
<div class="table-wrap">
<table>
    <thead><tr><th>Book</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($lines as $l): $b = $l['book']; ?>
        <tr>
            <td><a href="<?= e(url('book/show', ['id' => $b['book_id']])) ?>"><?= e($b['title']) ?></a><br><small class="muted"><?= e($b['author']) ?></small></td>
            <td><?= e(money($b['price'])) ?></td>
            <td>
                <form method="post" action="<?= e(url('cart/update')) ?>" class="inline-form">
                    <?= csrf_field() ?>
                    <input type="hidden" name="book_id" value="<?= (int)$b['book_id'] ?>">
                    <input class="qty" type="number" name="quantity" min="0" max="<?= (int)$b['stock'] ?>" value="<?= (int)$l['qty'] ?>" aria-label="Quantity">
                    <button class="btn btn-small btn-outline" type="submit">Update</button>
                </form>
            </td>
            <td><?= e(money($l['subtotal'])) ?></td>
            <td>
                <form method="post" action="<?= e(url('cart/remove')) ?>" class="inline">
                    <?= csrf_field() ?>
                    <input type="hidden" name="book_id" value="<?= (int)$b['book_id'] ?>">
                    <button class="btn btn-small btn-danger" type="submit">Remove</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="right">Total</th><th colspan="2"><?= e(money($total)) ?></th></tr></tfoot>
</table>
</div>

<form method="post" action="<?= e(url('cart/checkout')) ?>" class="checkout">
    <?= csrf_field() ?>
    <p class="muted">Payment is simulated &mdash; no real money is charged.</p>
    <?php if (current_user()): ?>
        <button class="btn" type="submit">Place order</button>
    <?php else: ?>
        <a class="btn" href="<?= e(url('auth/login')) ?>">Login to checkout</a>
    <?php endif; ?>
    <a class="btn btn-outline" href="<?= e(url('home/index')) ?>">Continue shopping</a>
</form>
<?php endif; ?>
