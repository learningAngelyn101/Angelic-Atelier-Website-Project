<section class="page-banner is-compact">
    <p class="script-line">your lovely finds</p>
    <h1>Shopping Bag</h1>
</section>
<section class="narrow-wrap">
<?php if (!$cartItems): ?>
    <div class="empty-state">
        <svg class="ico big" aria-hidden="true"><use href="#i-heart"/></svg>
        <h2>Your bag is waiting for something lovely.</h2>
        <p>Take a little look around our handmade collection.</p>
        <a class="btn btn-pill" href="index.php?page=shop">Continue shopping</a>
    </div>
<?php else: ?>
    <form method="post" action="index.php">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="update_cart">
        <div class="cart-table">
        <?php foreach ($cartItems as $item): ?>
            <div class="cart-row">
                <a class="cart-photo" href="<?= e($item['url']) ?>"><img src="<?= e($item['image_path']) ?>" alt="<?= e($item['product_name']) ?>" style="object-position: <?= e($item['focus']) ?>"></a>
                <div class="cart-product">
                    <h3><a href="<?= e($item['url']) ?>"><?= e($item['product_name']) ?></a></h3>
                    <p><?= e($item['category_name']) ?> · <?= e($item['price_text']) ?></p>
                    <small><?= e($item['stock_left']) ?> currently available</small>
                </div>
                <label class="qty">Qty
                    <input type="number" min="0" max="<?= e($item['max_qty']) ?>" name="quantities[<?= e($item['product_id']) ?>]" value="<?= e($item['quantity']) ?>">
                </label>
                <strong class="cart-line"><?= e($item['line_text']) ?></strong>
                <button class="remove-button" type="submit" form="remove-<?= e($item['product_id']) ?>" aria-label="Remove <?= e($item['product_name']) ?> from your bag">×</button>
            </div>
        <?php endforeach; ?>
        </div>
        <div class="cart-summary"><span>Subtotal</span><strong><?= e($cartSubtotalText) ?></strong></div>
        <p class="muted-note">Payment is not collected on this demo store. Your order is recorded when you place it.</p>
        <div class="cart-actions">
            <button class="btn btn-pill btn-outline" type="submit">Update bag</button>
            <a class="btn btn-pill btn-lg" href="index.php?page=checkout">Continue to checkout <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
        </div>
    </form>
    <?php foreach ($cartItems as $item): ?>
    <form id="remove-<?= e($item['product_id']) ?>" method="post" action="index.php" class="hidden-form">
        <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
        <input type="hidden" name="action" value="remove">
        <input type="hidden" name="product_id" value="<?= e($item['product_id']) ?>">
    </form>
    <?php endforeach; ?>
<?php endif; ?>
</section>
