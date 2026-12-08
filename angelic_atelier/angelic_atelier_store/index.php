<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config.php';
require __DIR__ . '/site.php';
require __DIR__ . '/includes/helpers.php';

if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
if (!isset($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));

$allowedPages = ['home', 'shop', 'product', 'about', 'contact', 'cart', 'checkout', 'success'];
$page = $_GET['page'] ?? 'home';
if (!in_array($page, $allowedPages, true)) $page = 'home';

$queryString = $_SERVER['QUERY_STRING'] ?? '';
$current_url = 'index.php' . ($queryString !== '' ? '?' . $queryString : '');

/* =====================================================================
 * Form actions (add to bag, update bag, remove, checkout)
 * =================================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'], $token)) {
        set_flash('error', 'Your session expired. Please try again.');
        redirect(page_url('shop'));
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'add') {
        $back = safe_back_url($_POST['back'] ?? null, page_url('shop'));
        $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        $qty = filter_input(INPUT_POST, 'quantity', FILTER_VALIDATE_INT);
        $qty = ($qty && $qty > 0) ? min($qty, 99) : 1;

        if (!$id) {
            set_flash('error', 'Please choose a valid product.');
            redirect($back);
        }
        $stmt = $pdo->prepare("
            SELECT p.product_id, p.product_name, COALESCE(SUM(s.remaining_stock), 0) AS stock_left
            FROM product p
            LEFT JOIN stock s ON s.product_id = p.product_id
            WHERE p.product_id = ? AND p.is_active = 1
            GROUP BY p.product_id, p.product_name
        ");
        $stmt->execute([$id]);
        $item = $stmt->fetch();
        if (!$item) {
            set_flash('error', 'That product is no longer available.');
        } else {
            $already = (int)($_SESSION['cart'][$id] ?? 0);
            if ($already + $qty > (int)$item['stock_left']) {
                set_flash('error', 'Only ' . (int)$item['stock_left'] . ' item(s) are currently in stock.');
            } else {
                $_SESSION['cart'][$id] = $already + $qty;
                set_flash('success', $item['product_name'] . ' is in your little shopping bag!');
            }
        }
        redirect($back);
    }

    if ($action === 'update_cart') {
        foreach (($_POST['quantities'] ?? []) as $id => $qtyValue) {
            $id = filter_var($id, FILTER_VALIDATE_INT);
            $qty = filter_var($qtyValue, FILTER_VALIDATE_INT);
            if (!$id) continue;
            if (!$qty || $qty < 1) {
                unset($_SESSION['cart'][$id]);
                continue;
            }
            $stmt = $pdo->prepare("SELECT COALESCE(SUM(remaining_stock),0) FROM stock WHERE product_id = ?");
            $stmt->execute([$id]);
            $available = (int)$stmt->fetchColumn();
            $_SESSION['cart'][$id] = min($qty, $available);
            if ($_SESSION['cart'][$id] < 1) unset($_SESSION['cart'][$id]);
        }
        set_flash('success', 'Your shopping bag has been updated.');
        redirect(page_url('cart'));
    }

    if ($action === 'remove') {
        $id = filter_input(INPUT_POST, 'product_id', FILTER_VALIDATE_INT);
        if ($id) unset($_SESSION['cart'][$id]);
        set_flash('success', 'Item removed from your shopping bag.');
        redirect(page_url('cart'));
    }

    if ($action === 'checkout') {
        $customerName = trim((string)($_POST['customer_name'] ?? ''));
        $customerContact = trim((string)($_POST['customer_contact'] ?? ''));

        if ($customerName === '' || mb_strlen($customerName) > 100) {
            set_flash('error', 'Please enter your name (up to 100 characters).');
            redirect(page_url('checkout'));
        }
        if (mb_strlen($customerContact) > 50) {
            set_flash('error', 'Contact information must be 50 characters or fewer.');
            redirect(page_url('checkout'));
        }
        if (empty($_SESSION['cart'])) {
            set_flash('error', 'Your shopping bag is empty.');
            redirect(page_url('shop'));
        }

        try {
            $pdo->beginTransaction();

            $orderLines = [];
            $grandTotal = 0.0;

            foreach ($_SESSION['cart'] as $productId => $requestedQty) {
                $productId = (int)$productId;
                $requestedQty = (int)$requestedQty;

                // Lock product and current price while this order is processed.
                $priceStmt = $pdo->prepare("
                    SELECT p.product_id, p.product_name, pp.price_id, pp.selling_price
                    FROM product p
                    JOIN product_price pp ON pp.product_id = p.product_id
                    WHERE p.product_id = ? AND p.is_active = 1
                      AND pp.is_current = 1
                      AND pp.effective_date <= CURDATE()
                      AND (pp.end_date IS NULL OR pp.end_date >= CURDATE())
                    LIMIT 1 FOR UPDATE
                ");
                $priceStmt->execute([$productId]);
                $product = $priceStmt->fetch();
                if (!$product) throw new RuntimeException('A product in your bag is no longer available.');

                // Lock all stock batches and allocate the requested quantity oldest first.
                $stockStmt = $pdo->prepare("
                    SELECT stock_id, remaining_stock
                    FROM stock
                    WHERE product_id = ? AND remaining_stock > 0
                    ORDER BY date_added ASC, stock_id ASC
                    FOR UPDATE
                ");
                $stockStmt->execute([$productId]);
                $batches = $stockStmt->fetchAll();

                $available = array_sum(array_map(fn($b) => (int)$b['remaining_stock'], $batches));
                if ($available < $requestedQty) {
                    throw new RuntimeException(
                        $product['product_name'] . ' has only ' . $available . ' item(s) left. Please update your bag.'
                    );
                }

                $remainingToAllocate = $requestedQty;
                $unitPrice = (float)$product['selling_price'];
                foreach ($batches as $batch) {
                    if ($remainingToAllocate <= 0) break;
                    $take = min($remainingToAllocate, (int)$batch['remaining_stock']);
                    if ($take <= 0) continue;

                    $updateStock = $pdo->prepare("
                        UPDATE stock
                        SET remaining_stock = remaining_stock - ?
                        WHERE stock_id = ? AND remaining_stock >= ?
                    ");
                    $updateStock->execute([$take, $batch['stock_id'], $take]);
                    if ($updateStock->rowCount() !== 1) {
                        throw new RuntimeException('Stock changed while placing your order. Please try again.');
                    }

                    $lineTotal = round($unitPrice * $take, 2);
                    $insertSale = $pdo->prepare("
                        INSERT INTO sale_item
                        (product_id, price_id, stock_id, customer_name, customer_contact,
                         sale_date, quantity, unit_price, line_total)
                        VALUES (?, ?, ?, ?, ?, CURDATE(), ?, ?, ?)
                    ");
                    $insertSale->execute([
                        $productId, $product['price_id'], $batch['stock_id'],
                        $customerName, $customerContact !== '' ? $customerContact : null,
                        $take, $unitPrice, $lineTotal
                    ]);

                    $remainingToAllocate -= $take;
                }

                $grandTotal += $unitPrice * $requestedQty;
                $orderLines[] = [
                    'name' => $product['product_name'],
                    'quantity' => $requestedQty,
                    'unit_price' => $unitPrice,
                    'line_total' => $unitPrice * $requestedQty,
                    'price_text' => money($unitPrice),
                    'line_text' => money($unitPrice * $requestedQty),
                ];
            }

            $pdo->commit();
            $_SESSION['last_order'] = [
                'customer_name' => $customerName,
                'items' => $orderLines,
                'total' => $grandTotal,
                'total_text' => money($grandTotal),
                'placed_at' => date('F j, Y')
            ];
            $_SESSION['cart'] = [];
            redirect(page_url('success'));
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            set_flash('error', $e instanceof RuntimeException ? $e->getMessage() : 'We could not complete your order. Please try again.');
            redirect(page_url('checkout'));
        }
    }
}

/* =====================================================================
 * Data for the page being shown
 * =================================================================== */
$flash = get_flash();
$csrf = $_SESSION['csrf'];
$cart_count = cart_count();
$social = social_links();
$year = date('Y');
$nav_page = $page === 'product' ? 'shop' : $page;
$db_error = false;

$page_title = 'Angelic Atelier — Handmade with Love';
$meta_description = 'Angelic Atelier is a small handmade creative studio: wallets, bags, pouches and hair accessories made with love.';

$products = [];
$featured = [];
$more_products = [];
$hero_slides = [];
$categories = [];
$visible = [];
$search = '';
$selectedCategory = '';
$product = null;
$images = [];
$related = [];
$cartItems = [];
$cartSubtotal = 0.0;
$cartSubtotalText = money(0);
$order = null;
$category_links = [];
$shop_count_text = '';
$has_thumbs = false;
$thumb_labels = [];

try {
    $products = fetch_products($pdo);
} catch (PDOException $e) {
    // Most likely the product-update migration has not been imported yet.
    $db_error = true;
}

if (!$db_error) {
    foreach ($products as $p) $categories[$p['category_name']] = true;
    $categories = array_keys($categories);

    if ($page === 'home') {
        foreach (FEATURED_PRODUCT_NAMES as $name) {
            $found = find_by_name($products, $name);
            if ($found) $featured[] = $found;
        }
        if (!$featured) $featured = array_slice($products, 0, 4);
        $featuredIds = array_column($featured, 'product_id');
        foreach ($products as $p) {
            if (!in_array($p['product_id'], $featuredIds, true)) $more_products[] = $p;
        }
        foreach (HERO_SLIDES as $pair) {
            $a = find_by_name($products, $pair[0]);
            $b = find_by_name($products, $pair[1]);
            if ($a && $b) $hero_slides[] = ['main' => $a, 'small' => $b, 'number' => count($hero_slides) + 1];
        }
    }

    if ($page === 'shop') {
        $page_title = 'The Shop — Angelic Atelier';
        $search = trim((string)($_GET['q'] ?? ''));
        if (mb_strlen($search) > 60) $search = mb_substr($search, 0, 60);
        $selectedCategory = trim((string)($_GET['category'] ?? ''));
        if ($selectedCategory !== '' && !in_array($selectedCategory, $categories, true)) $selectedCategory = '';
        $visible = fetch_products($pdo, $search, $selectedCategory);

        $category_links[] = ['label' => 'All', 'url' => page_url('shop'), 'active' => $selectedCategory === ''];
        foreach ($categories as $cat) {
            $category_links[] = [
                'label' => $cat,
                'url' => page_url('shop', ['category' => $cat]),
                'active' => $selectedCategory === $cat,
            ];
        }
        $n = count($visible);
        $shop_count_text = $n . ($n === 1 ? ' handmade piece' : ' handmade pieces');
        if ($search !== '') $shop_count_text .= ' for “' . $search . '”';
        if ($selectedCategory !== '') $shop_count_text .= ' in ' . $selectedCategory;
    }

    if ($page === 'product') {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $product = $id ? fetch_product($pdo, (int)$id) : null;
        if (!$product) {
            http_response_code(404);
            $page_title = 'Not found — Angelic Atelier';
        } else {
            $page_title = $product['product_name'] . ' — Angelic Atelier';
            $meta_description = $product['description'];
            $images = fetch_product_images($pdo, $product['product_id']);
            $has_thumbs = count($images) > 1;
            foreach ($images as $idx => $unused) $thumb_labels[] = $idx + 1;
            foreach ($products as $p) {
                if ($p['product_id'] !== $product['product_id']) $related[] = $p;
            }
            $related = array_slice($related, 0, 4);
        }
    }

    if (in_array($page, ['cart', 'checkout'], true) && !empty($_SESSION['cart'])) {
        $ids = array_map('intval', array_keys($_SESSION['cart']));
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare(PRODUCT_SELECT . " AND p.product_id IN ($placeholders) ORDER BY p.product_id");
        $stmt->execute($ids);
        $found = [];
        foreach ($stmt->fetchAll() as $row) {
            $item = decorate_product($row);
            $item['quantity'] = (int)$_SESSION['cart'][$item['product_id']];
            $item['line_total'] = $item['quantity'] * (float)$item['selling_price'];
            $item['line_text'] = money($item['line_total']);
            $item['max_qty'] = max(0, (int)$item['stock_left']);
            $cartItems[] = $item;
            $cartSubtotal += $item['line_total'];
            $found[$item['product_id']] = true;
        }
        // Drop anything in the bag that can no longer be shown or bought.
        foreach (array_keys($_SESSION['cart']) as $cartId) {
            if (!isset($found[(int)$cartId])) unset($_SESSION['cart'][$cartId]);
        }
        $cart_count = cart_count();
        $cartSubtotalText = money($cartSubtotal);
    }
}

if ($page === 'about') {
    $page_title = 'About Angelic Atelier — The Story Behind the Studio';
    $meta_description = 'Founded by Angelyn Marie Gabisan, Angelic Atelier is a small creative studio built on handmade crafts, art and self-expression.';
}
if ($page === 'contact') $page_title = 'Contact — Angelic Atelier';
if ($page === 'cart') $page_title = 'Shopping Bag — Angelic Atelier';
if ($page === 'checkout') $page_title = 'Checkout — Angelic Atelier';
if ($page === 'success') {
    $page_title = 'Thank you — Angelic Atelier';
    $order = $_SESSION['last_order'] ?? null;
}

/* =====================================================================
 * Render
 * =================================================================== */
include __DIR__ . '/views/layout_top.php';
if ($db_error && in_array($page, ['home', 'shop', 'product', 'cart', 'checkout'], true)) {
    include __DIR__ . '/views/db_notice.php';
} elseif ($page === 'product' && !$product) {
    include __DIR__ . '/views/not_found.php';
} else {
    include __DIR__ . '/views/' . $page . '.php';
}
include __DIR__ . '/views/layout_bottom.php';
