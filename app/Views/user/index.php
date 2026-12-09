<div class="page-head"><h1>Manage users</h1></div>

<div class="table-wrap">
<table>
    <thead><tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Orders</th><th>Joined</th><th>Actions</th></tr></thead>
    <tbody>
    <?php foreach ($users as $u): ?>
        <tr>
            <td><?= (int)$u['user_id'] ?></td>
            <td><?= e($u['username']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><span class="badge badge-<?= $u['role'] === 'admin' ? 'shipped' : 'pending' ?>"><?= e($u['role']) ?></span></td>
            <td><?= (int)$u['order_count'] ?></td>
            <td><?= e($u['created_at']) ?></td>
            <td class="actions">
                <a class="btn btn-small btn-outline" href="<?= e(url('user/edit', ['id' => $u['user_id']])) ?>">Edit</a>
                <?php if ((int)$u['user_id'] !== (int)current_user()['id']): ?>
                <form method="post" action="<?= e(url('user/delete')) ?>" class="inline" data-confirm="Delete this user?">
                    <?= csrf_field() ?>
                    <input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
                    <button class="btn btn-small btn-danger" type="submit">Delete</button>
                </form>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
</div>
