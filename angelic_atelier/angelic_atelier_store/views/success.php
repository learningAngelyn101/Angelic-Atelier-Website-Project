<section class="success-wrap">
<?php if ($order): ?>
    <svg class="ico big" aria-hidden="true"><use href="#i-heart-fill"/></svg>
    <p class="script-line">a little thank you</p>
    <h1>Your order is placed!</h1>
    <p class="success-copy">Thank you, <?= e($order['customer_name']) ?>. Your order has been recorded in Angelic Atelier&rsquo;s sales database.</p>
    <div class="receipt">
        <p class="eyebrow">Order summary · <?= e($order['placed_at']) ?></p>
        <?php foreach ($order['items'] as $line): ?>
        <div class="summary-line"><span><?= e($line['name']) ?> <small>× <?= e($line['quantity']) ?></small></span><strong><?= e($line['line_text']) ?></strong></div>
        <?php endforeach; ?>
        <div class="summary-total"><span>Total recorded</span><strong><?= e($order['total_text']) ?></strong></div>
        <p class="muted-note">Demo order only. No payment was collected.</p>
    </div>
    <a class="btn btn-pill btn-lg" href="index.php?page=shop">Back to the shop</a>
<?php else: ?>
    <svg class="ico big" aria-hidden="true"><use href="#i-heart"/></svg>
    <h1>Thank you for visiting!</h1>
    <p class="success-copy">Your previous order summary is no longer available in this session.</p>
    <a class="btn btn-pill btn-lg" href="index.php?page=shop">Browse the shop</a>
<?php endif; ?>
</section>
