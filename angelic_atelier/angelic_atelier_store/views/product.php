<section class="product-page">
    <nav class="crumbs" aria-label="Breadcrumb">
        <a href="index.php">Home</a><span aria-hidden="true">/</span>
        <a href="index.php?page=shop">Shop</a><span aria-hidden="true">/</span>
        <span aria-current="page"><?= e($product['product_name']) ?></span>
    </nav>

    <div class="product-layout">
        <div class="gallery">
            <figure class="gallery-main">
                <span class="tape is-one" aria-hidden="true"></span>
                <img id="gallery-main-img" src="<?= e($product['image_path']) ?>" alt="<?= e($product['product_name']) ?>, <?= e($product['second_name']) ?> by Angelic Atelier">
            </figure>
            <?php if ($has_thumbs): ?>
            <ul class="gallery-thumbs">
            <?php foreach ($images as $n => $img): ?>
                <li><a class="thumb <?= $n === 0 ? 'is-active' : '' ?>" href="<?= e($img) ?>" data-src="<?= e($img) ?>" aria-label="Show photo <?= e($thumb_labels[$n]) ?> of <?= e($product['product_name']) ?>">
                    <img src="<?= e($img) ?>" alt="" loading="lazy">
                </a></li>
            <?php endforeach; ?>
            </ul>
            <?php endif; ?>
        </div>

        <div class="product-info">
            <p class="eyebrow"><?= e($product['category_name']) ?></p>
            <h1><?= e($product['product_name']) ?></h1>
            <p class="product-price"><?= e($product['price_text']) ?></p>
            <p class="product-stock <?= $product['low_stock'] ? 'is-low' : '' ?>"><?= e($product['stock_text']) ?></p>

            <div class="note-card">
                <svg class="ico note-bow" aria-hidden="true"><use href="#i-bow"/></svg>
                <p><?= e($product['description']) ?></p>
            </div>

            <dl class="details">
                <div><dt>Style name</dt><dd><?= e($product['second_name']) ?></dd></div>
                <div><dt>Category</dt><dd><?= e($product['category_name']) ?></dd></div>
                <div><dt>Made</dt><dd>By hand, with love</dd></div>
                <div><dt>Availability</dt><dd><?= e($product['stock_text']) ?></dd></div>
            </dl>

            <?php if ($product['in_stock']): ?>
            <form method="post" class="buy-form" action="index.php">
                <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?= e($product['product_id']) ?>">
                <input type="hidden" name="back" value="<?= e($current_url) ?>">
                <label class="qty">Qty
                    <input type="number" name="quantity" value="1" min="1" max="<?= e($product['stock_left']) ?>">
                </label>
                <button class="btn btn-pill btn-lg btn-cart" type="submit"><svg class="ico" aria-hidden="true"><use href="#i-cart"/></svg> Add to Cart</button>
            </form>
            <?php else: ?>
            <span class="btn btn-pill btn-lg is-disabled">Out of stock</span>
            <?php endif; ?>

            <p class="back-link"><a class="text-link" href="index.php?page=shop">Back to the shop</a></p>
        </div>
    </div>
</section>

<?php if ($related): ?>
<section class="featured related" aria-labelledby="related-title">
    <div class="section-title">
        <span class="rule"></span>
        <svg class="ico title-bow" aria-hidden="true"><use href="#i-bow"/></svg>
        <h2 id="related-title">More from the atelier</h2>
        <svg class="ico title-bow" aria-hidden="true"><use href="#i-bow"/></svg>
        <span class="rule"></span>
    </div>
    <div class="featured-grid is-wide">
    <?php foreach ($related as $p): ?>
        <?php include __DIR__ . '/partials/product_card.php'; ?>
    <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
