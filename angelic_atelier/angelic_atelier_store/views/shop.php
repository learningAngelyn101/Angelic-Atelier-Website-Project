<section class="page-banner">
    <svg class="deco banner-sprig is-left" aria-hidden="true"><use href="#i-sprig-a"/></svg>
    <svg class="deco banner-sprig is-right" aria-hidden="true"><use href="#i-sprig-b"/></svg>
    <p class="script-line">find your little favorite</p>
    <h1>The Shop</h1>
    <p class="banner-sub">Handmade pieces, made with love.</p>
</section>

<section class="shop-wrap">
    <div class="shop-tools">
        <form class="search-form" method="get" action="index.php" role="search">
            <input type="hidden" name="page" value="shop">
            <?php if ($selectedCategory !== ''): ?><input type="hidden" name="category" value="<?= e($selectedCategory) ?>"><?php endif; ?>
            <label class="sr-only" for="search">Search the shop</label>
            <input id="search" type="search" name="q" value="<?= e($search) ?>" maxlength="60" placeholder="Search our little shop">
            <button class="btn btn-pill btn-sm" type="submit">Search</button>
        </form>
        <div class="chips" aria-label="Browse by category">
        <?php foreach ($category_links as $c): ?>
            <a class="chip <?= $c['active'] ? 'is-active' : '' ?>" href="<?= e($c['url']) ?>"><?= e($c['label']) ?></a>
        <?php endforeach; ?>
        </div>
    </div>

    <p class="shop-count"><?= e($shop_count_text) ?></p>

    <?php if ($visible): ?>
    <div class="shop-masonry">
        <?php foreach ($visible as $p): ?>
            <?php include __DIR__ . '/partials/product_card.php'; ?>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">
        <svg class="ico big" aria-hidden="true"><use href="#i-heart"/></svg>
        <h2>Nothing found just yet</h2>
        <p>Try another word, or wander through the whole collection.</p>
        <a class="btn btn-pill" href="index.php?page=shop">See everything</a>
    </div>
    <?php endif; ?>
</section>

<?php include __DIR__ . '/partials/social_cta.php'; ?>
