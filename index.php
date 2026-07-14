<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';
$pageTitle = 'Home';

$where = [];
$params = [];
$types = '';

if (!empty($_GET['q'])) {
    $where[] = 'p.name LIKE ?';
    $params[] = '%' . $_GET['q'] . '%';
    $types .= 's';
}
if (!empty($_GET['category'])) {
    $where[] = 'p.category_id = ?';
    $params[] = $_GET['category'];
    $types .= 'i';
}

$sql = "SELECT p.*, c.name AS category_name FROM products p
        JOIN categories c ON c.id = p.category_id";
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY p.created_at DESC';

$stmt = $conn->prepare($sql);
if ($params) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$products = $stmt->get_result();

include 'includes/header.php';
?>

<?php if (empty($_GET['q']) && empty($_GET['category'])): ?>
<section class="hero">
    <div class="container">
        <div>
            <span class="hero-badge">Cash on delivery, all across Pakistan</span>
            <h1>The bazaar,<br><em>brought online.</em></h1>
            <p>Electronics, fashion, home essentials and more — handpicked and delivered to your door.</p>
            <a href="#products" class="btn btn-accent">Start Shopping</a>
        </div>
        <div class="hero-art">
            <img src="https://picsum.photos/seed/heroA/300/300" alt="">
            <img src="https://picsum.photos/seed/heroB/300/300" alt="">
            <img src="https://picsum.photos/seed/heroC/300/300" alt="">
            <img src="https://picsum.photos/seed/heroD/300/300" alt="">
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section container" id="products">
    <div class="section-head">
        <div>
            <span class="eyebrow"><?php echo $products->num_rows; ?> items</span>
            <h2>
                <?php
                if (!empty($_GET['q'])) {
                    echo 'Results for "' . e($_GET['q']) . '"';
                } elseif (!empty($_GET['category'])) {
                    $catRes = $conn->query("SELECT name FROM categories WHERE id = " . (int)$_GET['category']);
                    echo e($catRes->fetch_assoc()['name'] ?? 'Products');
                } else {
                    echo 'Popular Right Now';
                }
                ?>
            </h2>
        </div>
    </div>

    <?php if ($products->num_rows === 0): ?>
        <div class="empty-state">
            <div class="icon">🔍</div>
            <h3>No products found</h3>
            <p>Try a different search term or browse another category.</p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php while ($p = $products->fetch_assoc()): ?>
                <div class="product-card">
                    <?php if ($p['stock'] <= 5 && $p['stock'] > 0): ?>
                        <span class="stock-badge">Only <?php echo $p['stock']; ?> left</span>
                    <?php elseif ($p['stock'] == 0): ?>
                        <span class="stock-badge">Sold out</span>
                    <?php endif; ?>
                    <a href="product.php?slug=<?php echo e($p['slug']); ?>">
                        <img class="product-thumb" src="<?php echo e($p['image']); ?>" alt="<?php echo e($p['name']); ?>">
                    </a>
                    <div class="product-body">
                        <div class="product-cat"><?php echo e($p['category_name']); ?></div>
                        <a href="product.php?slug=<?php echo e($p['slug']); ?>">
                            <div class="product-name"><?php echo e($p['name']); ?></div>
                        </a>
                        <span class="price-tag"><?php echo format_price($p['price']); ?></span>
                        <div class="product-actions">
                            <button class="btn btn-primary add-to-cart-btn" data-id="<?php echo $p['id']; ?>" <?php echo $p['stock'] == 0 ? 'disabled' : ''; ?>>
                                <?php echo $p['stock'] == 0 ? 'Sold Out' : 'Add to Cart'; ?>
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
