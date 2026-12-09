<div class="page-head">
    <h1><?= e($title) ?></h1>
    <?php if (is_admin()): ?>
    <form method="get" action="<?= e(url('order/index')) ?>" class="inline-form">
        <input type="hidden" name="r" value="order/index">
        <select name="status" aria-label="Filter by status" onchange="this.form.submit()">
            <option value="">All statuses</option>
            <?php foreach (Order::STATUSES as $s): ?>
                <option value="<?= e($s) ?>" <?= $s === $status ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php endif; ?>
</div>

<div class="table-wrap">
<table>
    <thead><tr><th>Order</th><?php if (is_admin()): ?><th>Customer</th><?php endif; ?><th>Date</th><th>Items</th><th>Total</th><th>Status</th><th></th></tr></thead>
    <tbody>
    <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= (int)$o['order_id'] ?></td>
            <?php if (is_admin()): ?><td><?= e($o['username']) ?></td><?php endif; ?>
            <td><?= e($o['order_date']) ?></td>
            <td><?= (int)$o['item_count'] ?></td>
            <td><?= e(money($o['total'])) ?></td>
            <td><?= status_badge($o['status']) ?></td>
            <td><a class="btn btn-small btn-outline" href="<?= e(url('order/show', ['id' => $o['order_id']])) ?>">View</a></td>
        </tr>
    <?php endforeach; ?>
    <?php if (!$orders): ?><tr><td colspan="7" class="center">No orders yet.</td></tr><?php endif; ?>
    </tbody>
</table>
</div>
