<article class="product-card">
    <a class="card-photo" href="<?= e($p['url']) ?>" aria-label="<?= e($p['product_name']) ?> — view details">
        <img src="<?= e($p['image_path']) ?>" alt="<?= e($p['product_name']) ?>, <?= e($p['second_name']) ?> by Angelic Atelier" loading="lazy" style="object-position: <?= e($p['focus']) ?>">
        <?php if (!$p['in_stock']): ?><span class="card-flag">Sold out</span><?php endif; ?>
    </a>
    <div class="card-body">
        <h3><a href="<?= e($p['url']) ?>"><?= e($p['product_name']) ?></a></h3>
        <p class="card-price"><?= e($p['price_text']) ?></p>
        <?php if ($p['low_stock']): ?><p class="card-stock is-low"><?= e($p['stock_text']) ?></p><?php endif; ?>
        <?php if ($p['in_stock']): ?>
        <form method="post" class="add-form" action="index.php">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= e($p['product_id']) ?>">
            <input type="hidden" name="back" value="<?= e($current_url) ?>">
            <button class="btn btn-pill btn-cart" type="submit"><svg class="ico" aria-hidden="true"><use href="#i-cart"/></svg> Add to Cart</button>
        </form>
        <?php else: ?>
        <span class="btn btn-pill is-disabled">Out of stock</span>
        <?php endif; ?>
    </div>
</article>
