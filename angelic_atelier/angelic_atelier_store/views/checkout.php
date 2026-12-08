<section class="page-banner is-compact">
    <p class="script-line">almost yours</p>
    <h1>Checkout</h1>
    <p class="banner-sub">Just a few details before your handmade finds are yours.</p>
</section>
<section class="checkout-layout">
<?php if (!$cartItems): ?>
    <div class="empty-state">
        <h2>Your shopping bag is empty.</h2>
        <a class="btn btn-pill" href="index.php?page=shop">Visit the shop</a>
    </div>
<?php else: ?>
    <div class="checkout-form-wrap">
        <p class="eyebrow">Customer details</p>
        <h2>Where should we start?</h2>
        <form method="post" class="checkout-form" action="index.php">
            <input type="hidden" name="csrf" value="<?= e($csrf) ?>">
            <input type="hidden" name="action" value="checkout">
            <label>Your name <span>*</span>
                <input type="text" name="customer_name" maxlength="100" required placeholder="e.g. Jamie Santos">
            </label>
            <label>Contact number or email <small>(optional)</small>
                <input type="text" name="customer_contact" maxlength="50" placeholder="How can we reach you?">
            </label>
            <div class="payment-note">
                <svg class="ico" aria-hidden="true"><use href="#i-heart"/></svg>
                <div><strong>Demo checkout, no payment needed</strong>
                <p>There is no online payment. Clicking &ldquo;Place order&rdquo; records the sale and updates the product stock in the database.</p></div>
            </div>
            <button class="btn btn-pill btn-lg place-order" type="submit">Place my order</button>
        </form>
    </div>
    <aside class="order-summary">
        <p class="eyebrow">Your order</p>
        <h2>A little bundle of joy</h2>
        <?php foreach ($cartItems as $item): ?>
        <div class="summary-line"><span><?= e($item['product_name']) ?> <small>× <?= e($item['quantity']) ?></small></span><strong><?= e($item['line_text']) ?></strong></div>
        <?php endforeach; ?>
        <div class="summary-total"><span>Total</span><strong><?= e($cartSubtotalText) ?></strong></div>
        <p class="muted-note">No payment will be charged.</p>
    </aside>
<?php endif; ?>
</section>
