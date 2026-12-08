<section class="hero" aria-label="Welcome to Angelic Atelier">
    <div class="hero-paper" aria-hidden="true"></div>
    <div class="hero-copy">
        <svg class="deco hero-bow" aria-hidden="true"><use href="#i-bow"/></svg>
        <svg class="deco hero-star" aria-hidden="true"><use href="#i-sparkle"/></svg>
        <svg class="deco hero-sprig is-one" aria-hidden="true"><use href="#i-sprig-b"/></svg>
        <svg class="deco hero-sprig is-two" aria-hidden="true"><use href="#i-sprig-a"/></svg>
        <p class="hero-script">welcome to</p>
        <h1>angelic atelier</h1>
        <p class="hero-lead">handmade with love,<br>made especially for you <svg class="ico" aria-hidden="true"><use href="#i-heart"/></svg></p>
        <a class="btn btn-pill btn-lg" href="index.php?page=shop">Shop Now <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    </div>
    <div class="hero-stage">
    <?php foreach ($hero_slides as $i => $slide): ?>
        <div class="hero-slide <?= $i === 0 ? 'is-active' : '' ?>" data-slide="<?= e($i) ?>">
            <a class="hero-photo is-main" href="<?= e($slide['main']['url']) ?>">
                <img src="<?= e($slide['main']['image_path']) ?>" alt="<?= e($slide['main']['product_name']) ?> by Angelic Atelier" style="object-position: <?= e($slide['main']['focus']) ?>">
                <span class="hero-tag"><?= e($slide['main']['product_name']) ?> · <?= e($slide['main']['price_text']) ?></span>
            </a>
            <a class="hero-photo is-small" href="<?= e($slide['small']['url']) ?>">
                <img src="<?= e($slide['small']['image_path']) ?>" alt="<?= e($slide['small']['product_name']) ?> by Angelic Atelier" style="object-position: <?= e($slide['small']['focus']) ?>">
                <span class="hero-tag"><?= e($slide['small']['product_name']) ?> · <?= e($slide['small']['price_text']) ?></span>
            </a>
        </div>
    <?php endforeach; ?>
        <svg class="deco hero-heart is-one" aria-hidden="true"><use href="#i-heart"/></svg>
        <svg class="deco hero-heart is-two" aria-hidden="true"><use href="#i-heart"/></svg>
    </div>
    <div class="hero-dots" role="group" aria-label="Choose a slide">
    <?php foreach ($hero_slides as $i => $slide): ?>
        <button type="button" class="hero-dot <?= $i === 0 ? 'is-active' : '' ?>" data-go="<?= e($i) ?>" aria-label="Show slide <?= e($slide['number']) ?>"></button>
    <?php endforeach; ?>
    </div>
</section>

<section class="featured" aria-labelledby="featured-title">
    <div class="section-title">
        <span class="rule"></span>
        <svg class="ico title-bow" aria-hidden="true"><use href="#i-bow"/></svg>
        <h2 id="featured-title">Featured Products</h2>
        <svg class="ico title-bow" aria-hidden="true"><use href="#i-bow"/></svg>
        <span class="rule"></span>
    </div>
    <div class="featured-layout">
        <div class="featured-grid">
        <?php foreach ($featured as $p): ?>
            <?php include __DIR__ . '/partials/product_card.php'; ?>
        <?php endforeach; ?>
        </div>
        <aside class="atelier-note" aria-labelledby="note-title">
            <svg class="ico note-bow" aria-hidden="true"><use href="#i-bow"/></svg>
            <h3 id="note-title">about our atelier <svg class="ico" aria-hidden="true"><use href="#i-heart"/></svg></h3>
            <p>A little studio built on creativity, passion, and the belief that beautiful things are made with love.</p>
            <span class="note-divider" aria-hidden="true"><svg class="ico"><use href="#i-sparkle"/></svg></span>
            <a class="btn btn-pill btn-soft" href="index.php?page=about">Learn More <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
            <img class="note-mark" src="assets/brand/angelic-atelier-monogram-420.png" alt="" width="420" height="420" loading="lazy">
        </aside>
    </div>
    <p class="center-link"><a class="text-link" href="index.php?page=shop">Discover Our Creations <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
</section>

<section class="maker" aria-labelledby="maker-title">
    <div class="maker-photo">
        <span class="tape is-one" aria-hidden="true"></span>
        <span class="tape is-two" aria-hidden="true"></span>
        <img src="assets/img/founder-2.jpg" alt="Angelyn Marie Gabisan, founder of Angelic Atelier, reading a book" width="900" height="1200" loading="lazy">
        <p class="photo-caption">Angelyn Marie Gabisan</p>
    </div>
    <div class="maker-copy">
        <p class="script-line">meet the maker</p>
        <h2 id="maker-title">A dream in the making</h2>
        <p>Angelic Atelier was founded by <strong>Angelyn Marie Gabisan</strong>, a 19-year-old aspiring artist and entrepreneur. It began with her love for handmade crafts, art and self-expression, and it hopes to grow into a full-time creative studio where people can discover their artistic side, learn to sew and make something meaningful with their own hands.</p>
        <p class="maker-quote">“Beautiful things are made with love.”</p>
        <a class="text-link" href="index.php?page=about">Read the whole story <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a>
    </div>
</section>

<?php if ($more_products): ?>
<section class="treasures" aria-labelledby="treasures-title">
    <div class="treasures-head">
        <p class="script-line">a peek inside the atelier</p>
        <h2 id="treasures-title">More little treasures</h2>
    </div>
    <ul class="treasure-strip">
    <?php foreach ($more_products as $p): ?>
        <li class="treasure">
            <a href="<?= e($p['url']) ?>">
                <img src="<?= e($p['image_path']) ?>" alt="<?= e($p['product_name']) ?>, <?= e($p['second_name']) ?> by Angelic Atelier" loading="lazy" style="object-position: <?= e($p['focus']) ?>">
                <span class="treasure-name"><?= e($p['product_name']) ?></span>
                <span class="treasure-price"><?= e($p['price_text']) ?></span>
            </a>
        </li>
    <?php endforeach; ?>
    </ul>
    <p class="center-link"><a class="text-link" href="index.php?page=shop">View the whole collection <svg class="ico" aria-hidden="true"><use href="#i-arrow"/></svg></a></p>
</section>
<?php endif; ?>

<?php include __DIR__ . '/partials/social_cta.php'; ?>
