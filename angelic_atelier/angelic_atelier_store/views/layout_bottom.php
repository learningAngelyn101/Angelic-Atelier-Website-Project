</main>

<footer class="site-footer">
    <div class="footer-wave" aria-hidden="true"></div>
    <svg class="footer-sprig is-left" aria-hidden="true"><use href="#i-sprig-a"/></svg>
    <svg class="footer-sprig is-right" aria-hidden="true"><use href="#i-sprig-b"/></svg>
    <div class="footer-inner">
        <div class="footer-brand">
            <a href="index.php" aria-label="Angelic Atelier — home">
                <img src="assets/brand/angelic-atelier-logo-700.png" width="700" height="389" alt="Angelic Atelier — handmade with love" loading="lazy">
            </a>
            <p>A little handmade studio, founded by Angelyn Marie Gabisan, built on creativity, passion and the belief that beautiful things are made with love.</p>
        </div>
        <nav class="footer-nav" aria-label="Footer">
            <a href="index.php">Home</a>
            <a href="index.php?page=shop">Shop</a>
            <a href="index.php?page=about">About</a>
            <a href="index.php?page=contact">Contact</a>
            <a href="index.php?page=cart">Bag (<?= e($cart_count) ?>)</a>
        </nav>
        <div class="footer-social">
            <p class="footer-follow">Follow our little atelier</p>
            <ul class="social-dots">
            <?php foreach ($social as $s): ?>
                <li><a href="<?= e($s['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($s['label']) ?>: <?= e($s['handle']) ?> (opens in a new tab)" title="<?= e($s['label']) ?>">
                    <svg class="ico" aria-hidden="true"><use href="#i-<?= e($s['key']) ?>"/></svg>
                </a></li>
            <?php endforeach; ?>
            </ul>
            <p class="footer-script">handmade with love <svg class="ico" aria-hidden="true"><use href="#i-heart"/></svg></p>
        </div>
    </div>
    <p class="copyright">© <?= e($year) ?> Angelic Atelier · A little handmade happiness</p>
</footer>
<script src="assets/site.js" defer></script>
</body>
</html>
