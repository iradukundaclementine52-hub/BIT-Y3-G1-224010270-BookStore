<section class="card form-card narrow">
    <h1>Create account</h1>
    <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="post" action="<?= e(url('auth/register')) ?>" novalidate data-validate>
        <?= csrf_field() ?>
        <div class="field">
            <label for="username">Username</label>
            <input id="username" name="username" required pattern="[A-Za-z0-9_]{3,30}" maxlength="30"
                   data-msg="3-30 characters: letters, numbers or underscore." autocomplete="username"
                   value="<?= old($input, 'username') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required maxlength="120" autocomplete="email"
                   value="<?= old($input, 'email') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password"
                   data-strong="1" data-msg="At least 8 characters with a letter and a number.">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="confirm_password">Confirm password</label>
            <input id="confirm_password" name="confirm_password" type="password" required
                   data-match="password" autocomplete="new-password">
            <small class="field-error"></small>
        </div>
        <button class="btn btn-block" type="submit">Register</button>
    </form>
    <p class="muted center">Already registered? <a href="<?= e(url('auth/login')) ?>">Login</a></p>
</section>
