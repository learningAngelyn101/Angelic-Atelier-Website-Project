<section class="page-banner">
    <svg class="deco banner-sprig is-left" aria-hidden="true"><use href="#i-sprig-a"/></svg>
    <svg class="deco banner-sprig is-right" aria-hidden="true"><use href="#i-sprig-b"/></svg>
    <p class="script-line">say hello</p>
    <h1>Contact</h1>
    <p class="banner-sub">We would love to hear from you.</p>
</section>

<section class="contact-wrap">
    <div class="contact-intro">
        <p>The best way to reach our little atelier is through our social pages. Send us a message, follow along with new creations, or just come say hi.</p>
    </div>
    <ul class="contact-cards">
    <?php foreach ($social as $s): ?>
        <li>
            <a class="contact-card is-<?= e($s['key']) ?>" href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer">
                <span class="contact-icon"><svg class="ico" aria-hidden="true"><use href="#i-<?= e($s['key']) ?>"/></svg></span>
                <span class="contact-text">
                    <span class="contact-label"><?= e($s['label']) ?></span>
                    <strong><?= e($s['handle']) ?></strong>
                    <em><?= e($s['cta']) ?></em>
                </span>
                <svg class="ico contact-go" aria-hidden="true"><use href="#i-arrow"/></svg>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
    <div class="note-card contact-note">
        <svg class="ico note-bow" aria-hidden="true"><use href="#i-bow"/></svg>
        <p>Ready to bring something home? Browse the shop, add your favorites to your bag, and check out. <a class="text-link" href="index.php?page=shop">Visit the shop</a></p>
    </div>
</section>
