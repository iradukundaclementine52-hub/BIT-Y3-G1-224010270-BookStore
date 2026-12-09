<div class="page-head">
    <h1>Order #<?= (int)$order['order_id'] ?> <?= status_badge($order['status']) ?></h1>
    <a class="btn btn-outline" href="<?= e(url('order/index')) ?>">&larr; All orders</a>
</div>

<section class="card">
    <p><strong>Customer:</strong> <?= e($order['username']) ?> (<?= e($order['email']) ?>)</p>
    <p><strong>Placed:</strong> <?= e($order['order_date']) ?></p>
</section>

<div class="table-wrap">
<table>
    <thead><tr><th>Book</th><th>Unit price</th><th>Qty</th><th>Line total</th></tr></thead>
    <tbody>
    <?php foreach ($items as $it): ?>
        <tr>
            <td><?= e($it['title']) ?><br><small class="muted"><?= e($it['author']) ?></small></td>
            <td><?= e(money($it['unit_price'])) ?></td>
            <td><?= (int)$it['quantity'] ?></td>
            <td><?= e(money($it['unit_price'] * $it['quantity'])) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot><tr><th colspan="3" class="right">Total</th><th><?= e(money($order['total'])) ?></th></tr></tfoot>
</table>
</div>

<?php if (!is_admin() && $order['status'] === 'pending'): ?>
    <form method="post" action="<?= e(url('order/cancel')) ?>" data-confirm="Cancel this order?">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$order['order_id'] ?>">
        <button class="btn btn-danger" type="submit">Cancel order</button>
    </form>
<?php endif; ?>

<?php if (is_admin()): ?>
<section class="card">
    <h2>Admin actions</h2>
    <form method="post" action="<?= e(url('order/status')) ?>" class="inline-form">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$order['order_id'] ?>">
        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach (Order::STATUSES as $s): ?>
                <option value="<?= e($s) ?>" <?= $s === $order['status'] ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn" type="submit">Update status</button>
    </form>
    <form method="post" action="<?= e(url('order/delete')) ?>" data-confirm="Permanently delete this order?" class="mt">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int)$order['order_id'] ?>">
        <button class="btn btn-danger" type="submit">Delete order</button>
        <small class="muted">Only delivered or cancelled orders can be deleted.</small>
    </form>
</section>
<?php endif; ?>
