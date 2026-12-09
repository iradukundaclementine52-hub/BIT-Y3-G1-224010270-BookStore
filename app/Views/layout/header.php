<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? APP_NAME) ?> | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body data-auth="<?= current_user() ? '1' : '0' ?>" data-csrf="<?= e(csrf_token()) ?>"
      data-login-url="<?= e(url('auth/login')) ?>" data-cart-add-url="<?= e(url('cart/add')) ?>">
<header class="site-header">
    <div class="container nav-bar">
        <a class="brand" href="<?= e(url('home/index')) ?>">&#128214; <?= e(APP_NAME) ?></a>
        <button class="nav-toggle" id="navToggle" aria-label="Toggle menu" aria-expanded="false">&#9776;</button>
        <nav class="nav" id="mainNav">
            <a href="<?= e(url('home/index')) ?>">Books</a>
            <a href="<?= e(url('cart/index')) ?>">Cart<?php if (cart_count() > 0): ?> <span class="pill"><?= (int)cart_count() ?></span><?php endif; ?></a>
            <?php if (current_user()): ?>
                <a href="<?= e(url('order/index')) ?>"><?= is_admin() ? 'Orders' : 'My orders' ?></a>
                <?php if (is_admin()): ?>
                    <a href="<?= e(url('dashboard/index')) ?>">Dashboard</a>
                    <a href="<?= e(url('book/manage')) ?>">Manage books</a>
                    <a href="<?= e(url('user/index')) ?>">Users</a>
                <?php endif; ?>
                <span class="who">Hi, <?= e(current_user()['username']) ?></span>
                <form method="post" action="<?= e(url('auth/logout')) ?>" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-small btn-outline">Logout</button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('auth/login')) ?>">Login</a>
                <a href="<?= e(url('auth/register')) ?>" class="btn btn-small">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php foreach (pull_flashes() as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?>" role="alert"><?= e($f['message']) ?></div>
    <?php endforeach; ?>
