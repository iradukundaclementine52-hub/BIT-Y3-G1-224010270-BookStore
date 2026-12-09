<section class="card form-card">
    <h1><?= $book ? 'Edit book' : 'Add book' ?></h1>

    <?php if ($errors): ?>
        <div class="alert alert-error"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="post" novalidate data-validate
          action="<?= e($book ? url('book/edit', ['id' => $book['book_id']]) : url('book/create')) ?>">
        <?= csrf_field() ?>

        <div class="field">
            <label for="isbn">ISBN (10 or 13 digits)</label>
            <input id="isbn" name="isbn" required pattern="[0-9\-]{10,17}" maxlength="17"
                   data-msg="ISBN must be 10 or 13 digits." value="<?= old($input, 'isbn') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="title">Title</label>
            <input id="title" name="title" required maxlength="200" value="<?= old($input, 'title') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="author">Author</label>
            <input id="author" name="author" required maxlength="120" value="<?= old($input, 'author') ?>">
            <small class="field-error"></small>
        </div>
        <div class="field">
            <label for="category">Category</label>
            <input id="category" name="category" required maxlength="60" list="catlist" value="<?= old($input, 'category') ?>">
            <datalist id="catlist"><?php foreach ($categories as $c): ?><option value="<?= e($c) ?>"><?php endforeach; ?></datalist>
            <small class="field-error"></small>
        </div>
        <div class="row">
            <div class="field">
                <label for="price">Price (<?= e(CURRENCY) ?>)</label>
                <input id="price" name="price" type="number" step="0.01" min="0" required value="<?= old($input, 'price') ?>">
                <small class="field-error"></small>
            </div>
            <div class="field">
                <label for="stock">Stock</label>
                <input id="stock" name="stock" type="number" step="1" min="0" required value="<?= old($input, 'stock', '0') ?>">
                <small class="field-error"></small>
            </div>
        </div>
        <button class="btn" type="submit"><?= $book ? 'Save changes' : 'Add book' ?></button>
        <a class="btn btn-outline" href="<?= e(url('book/manage')) ?>">Cancel</a>
    </form>
</section>
