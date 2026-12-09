<section class="card form-card narrow">
    <h1>Edit user #<?= (int)$user['user_id'] ?></h1>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('user/edit', ['id' => $user['user_id']])) ?>" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" required pattern="[A-Za-z0-9_]{3,30}" maxlength="30"
                   data-msg="3-30 characters: letters, numbers or underscore." value="<?= old($input, 'username') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required maxlength="120" value="<?= old($input, 'email') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="role">Role</label>
            <select id="role" name="role">
                <?php foreach (['customer', 'admin'] as $r): ?>
                    <option value="<?= $r ?>" <?= ($input['role'] ?? '') === $r ? 'selected' : '' ?>><?= ucfirst($r) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field">
            <label for="password">New password <small class="muted">(leave blank to keep current)</small></label>
            <input id="password" name="password" type="password" minlength="8" autocomplete="new-password"
                   data-strong="1" data-optional="1" data-msg="At least 8 characters with a letter and a number.">
            <small class="field-error"></small>
        </div>
        <button class="btn" type="submit">Save changes</button>
        <a class="btn btn-outline" href="<?= e(url('user/index')) ?>">Cancel</a>
    </form>
</section>
