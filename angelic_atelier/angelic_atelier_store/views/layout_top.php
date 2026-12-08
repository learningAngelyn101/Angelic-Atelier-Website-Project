<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title) ?></title>
    <meta name="description" content="<?= e($meta_description) ?>">
    <meta name="theme-color" content="#fbf1ea">
    <link rel="icon" href="favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="assets/brand/favicon-32.png">
    <link rel="apple-touch-icon" href="assets/brand/apple-touch-icon.png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Lora:ital,wght@0,400;0,500;0,600;1,400&family=Parisienne&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
    <script>document.documentElement.classList.add('js');</script>
</head>
<body class="page-<?= e($page) ?>">
<?php include __DIR__ . '/partials/sprite.php'; ?>

<div class="topbar">
    <span class="topbar-rule"></span>
    <span class="topbar-text">
        <svg class="ico topbar-bow" aria-hidden="true"><use href="#i-bow"/></svg>
        <span>handmade with love</span>
        <svg class="ico topbar-heart" aria-hidden="true"><use href="#i-heart"/></svg>
        <svg class="ico topbar-bow is-flipped" aria-hidden="true"><use href="#i-bow"/></svg>
    </span>
    <span class="topbar-rule"></span>
</div>

<header class="site-header">
    <a class="brand" href="index.php" aria-label="Angelic Atelier, handmade with love — home">
        <img src="assets/brand/angelic-atelier-logo-700.png" width="700" height="389" alt="Angelic Atelier — handmade with love">
    </a>
    <nav class="main-nav" aria-label="Main">
        <a class="<?= $nav_page === 'home' ? 'is-active' : '' ?>" href="index.php">Home</a>
        <a class="<?= $nav_page === 'shop' ? 'is-active' : '' ?>" href="index.php?page=shop">Shop</a>
        <a class="<?= $nav_page === 'about' ? 'is-active' : '' ?>" href="index.php?page=about">About</a>
        <a class="<?= $nav_page === 'contact' ? 'is-active' : '' ?>" href="index.php?page=contact">Contact</a>
    </nav>
    <div class="header-actions">
        <a class="icon-btn" href="index.php?page=shop#search" aria-label="Search the shop">
            <svg class="ico" aria-hidden="true"><use href="#i-search"/></svg>
        </a>
        <a class="icon-btn cart-link" href="index.php?page=cart" aria-label="Shopping bag, <?= e($cart_count) ?> items">
            <svg class="ico" aria-hidden="true"><use href="#i-cart"/></svg>
            <span class="cart-badge"><?= e($cart_count) ?></span>
        </a>
    </div>
</header>
<div class="lace" aria-hidden="true"></div>

<main id="main">
<?php if ($flash): ?>
    <div class="flash is-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></div>
<?php endif; ?>
