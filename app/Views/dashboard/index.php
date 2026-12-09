<h1>Admin dashboard</h1>

<div class="stats">
    <div class="stat"><span><?= (int)$stats['books'] ?></span>Books</div>
    <div class="stat"><span><?= (int)$stats['users'] ?></span>Users</div>
    <div class="stat"><span><?= (int)$stats['orders'] ?></span>Orders</div>
    <div class="stat"><span><?= (int)$stats['pending'] ?></span>Pending</div>
    <div class="stat"><span><?= e(money($stats['revenue'])) ?></span>Revenue</div>
</div>

<section class="card">
    <h2>Low stock (5 or fewer)</h2>
    <?php if ($lowStock): ?>
    <ul class="plain">
        <?php foreach ($lowStock as $b): ?>
            <li><a href="<?= e(url('book/edit', ['id' => $b['book_id']])) ?>"><?= e($b['title']) ?></a>
                &mdash; <strong><?= (int)$b['stock'] ?></strong> left</li>
        <?php endforeach; ?>
    </ul>
    <?php else: ?><p class="muted">All books are well stocked.</p><?php endif; ?>
</section>
