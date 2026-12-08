<?php
declare(strict_types=1);

/* ---------------------------------------------------------------------
 * Small helpers
 * ------------------------------------------------------------------- */
function e($value): string {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
function money($amount): string {
    return '₱' . number_format((float)$amount, 2);
}
function page_url(string $page = 'home', array $params = []): string {
    $query = [];
    if ($page !== 'home') $query['page'] = $page;
    $query = array_merge($query, $params);
    return 'index.php' . ($query ? '?' . http_build_query($query) : '');
}
function redirect(string $url = 'index.php'): never {
    header('Location: ' . $url);
    exit;
}
function set_flash(string $type, string $message): void {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function get_flash(): ?array {
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
function cart_count(): int {
    return array_sum(array_map('intval', $_SESSION['cart'] ?? []));
}
/* Only allow redirects back to this site's own index.php pages. */
function safe_back_url(?string $url, string $fallback): string {
    if ($url !== null && preg_match('/^index\.php(\?[A-Za-z0-9_=&%.\-]*)?$/', $url) === 1) {
        return $url;
    }
    return $fallback;
}

/* ---------------------------------------------------------------------
 * Products
 * ------------------------------------------------------------------- */
const PRODUCT_SELECT = "
    SELECT p.product_id, p.product_name, p.second_name, p.description,
           c.category_name, pp.price_id, pp.selling_price,
           COALESCE((SELECT SUM(s.remaining_stock) FROM stock s
                      WHERE s.product_id = p.product_id), 0) AS stock_left,
           (SELECT pi.image_path FROM product_image pi
             WHERE pi.product_id = p.product_id
             ORDER BY pi.is_primary DESC, pi.sort_order ASC, pi.image_id ASC
             LIMIT 1) AS image_path
      FROM product p
      JOIN category c ON c.category_id = p.category_id
      JOIN product_price pp ON pp.product_id = p.product_id
           AND pp.is_current = 1
           AND pp.effective_date <= CURDATE()
           AND (pp.end_date IS NULL OR pp.end_date >= CURDATE())
     WHERE p.is_active = 1
       AND EXISTS (SELECT 1 FROM product_image px WHERE px.product_id = p.product_id)
";

/* Adds the display fields the page templates use. */
function decorate_product(array $p): array {
    $stock = (int)$p['stock_left'];
    $p['product_id'] = (int)$p['product_id'];
    $p['url'] = page_url('product', ['id' => $p['product_id']]);
    $p['focus'] = IMAGE_FOCUS[$p['product_name']] ?? IMAGE_FOCUS_DEFAULT;
    $p['price_text'] = money($p['selling_price']);
    $p['in_stock'] = $stock > 0;
    $p['low_stock'] = $stock > 0 && $stock < 5;
    $p['stock_text'] = $stock > 0
        ? ($stock < 5 ? 'Only ' . $stock . ' left' : $stock . ' in stock')
        : 'Sold out';
    return $p;
}

function fetch_products(PDO $pdo, string $search = '', string $category = ''): array {
    $sql = PRODUCT_SELECT;
    $args = [];
    if ($category !== '') {
        $sql .= ' AND c.category_name = ?';
        $args[] = $category;
    }
    if ($search !== '') {
        $sql .= ' AND (p.product_name LIKE ? OR p.second_name LIKE ? OR p.description LIKE ? OR c.category_name LIKE ?)';
        $like = '%' . $search . '%';
        array_push($args, $like, $like, $like, $like);
    }
    $sql .= ' ORDER BY p.product_id ASC';
    $stmt = $pdo->prepare($sql);
    $stmt->execute($args);
    return array_map('decorate_product', $stmt->fetchAll());
}

function fetch_product(PDO $pdo, int $id): ?array {
    $stmt = $pdo->prepare(PRODUCT_SELECT . ' AND p.product_id = ? LIMIT 1');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ? decorate_product($row) : null;
}

function fetch_product_images(PDO $pdo, int $id): array {
    $stmt = $pdo->prepare('
        SELECT image_path FROM product_image
         WHERE product_id = ?
         ORDER BY is_primary DESC, sort_order ASC, image_id ASC');
    $stmt->execute([$id]);
    return array_column($stmt->fetchAll(), 'image_path');
}

function find_by_name(array $products, string $name): ?array {
    foreach ($products as $p) {
        if ($p['product_name'] === $name) return $p;
    }
    return null;
}

/* ---------------------------------------------------------------------
 * Social links
 * ------------------------------------------------------------------- */
function social_links(): array {
    $facebook = SOCIAL_FACEBOOK_URL !== '' ? SOCIAL_FACEBOOK_URL : SOCIAL_FACEBOOK_FALLBACK_URL;
    return [
        ['key' => 'instagram', 'label' => 'Instagram', 'cta' => 'Explore Our Instagram', 'handle' => SOCIAL_INSTAGRAM_HANDLE, 'url' => SOCIAL_INSTAGRAM_URL],
        ['key' => 'tiktok',    'label' => 'TikTok',    'cta' => 'A Little More Magic on TikTok', 'handle' => SOCIAL_TIKTOK_HANDLE, 'url' => SOCIAL_TIKTOK_URL],
        ['key' => 'facebook',  'label' => 'Facebook',  'cta' => 'Find Us on Facebook', 'handle' => SOCIAL_FACEBOOK_NAME, 'url' => $facebook],
    ];
}
