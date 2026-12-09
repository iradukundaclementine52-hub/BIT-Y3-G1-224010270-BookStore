<section class="card form-card narrow">
    <h1>Login</h1>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('auth/login')) ?>" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="login">Username or email</label>
            <input id="login" name="login" required autocomplete="username" value="<?= old($input, 'login') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required autocomplete="current-password">
            <small class="field-error"></small>
        </div>
        <button class="btn btn-block" type="submit">Login</button>
    </form>
    <p class="muted center">No account? <a href="<?= e(url('auth/register')) ?>">Register here</a></p>
</section>
