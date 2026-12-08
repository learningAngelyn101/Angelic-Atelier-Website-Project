<section class="social-cta">
    <svg class="deco social-sprig is-left" aria-hidden="true"><use href="#i-sprig-b"/></svg>
    <svg class="deco social-sprig is-right" aria-hidden="true"><use href="#i-sprig-a"/></svg>
    <p class="script-line">Follow Our Little Atelier</p>
    <h2>Stay connected with Angelic Atelier</h2>
    <p class="social-cta-copy">New creations, little behind-the-scenes moments and everything handmade, all in one cozy corner of the internet.</p>
    <div class="social-buttons">
    <?php foreach ($social as $s): ?>
        <a class="social-btn" href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer">
            <svg class="ico" aria-hidden="true"><use href="#i-<?= e($s['key']) ?>"/></svg>
            <span><strong><?= e($s['cta']) ?></strong><small><?= e($s['handle']) ?></small></span>
        </a>
    <?php endforeach; ?>
    </div>
</section>
