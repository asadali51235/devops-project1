<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';

if (empty($_GET['slug'])) {
    redirect('index.php');
}

$stmt = $conn->prepare("SELECT p.*, c.name AS category_name, c.id AS cat_id FROM products p
                         JOIN categories c ON c.id = p.category_id
                         WHERE p.slug = ?");
$stmt->bind_param('s', $_GET['slug']);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    redirect('index.php');
}

$pageTitle = $product['name'];

// Related products from the same category
$related = $conn->prepare("SELECT * FROM products WHERE category_id = ? AND id != ? LIMIT 4");
$related->bind_param('ii', $product['cat_id'], $product['id']);
$related->execute();
$relatedResult = $related->get_result();

include 'includes/header.php';
?>

<section class="section container">
    <div class="product-detail">
        <img src="<?php echo e($product['image']); ?>" alt="<?php echo e($product['name']); ?>">

        <div>
            <div class="product-cat"><?php echo e($product['category_name']); ?></div>
            <h1><?php echo e($product['name']); ?></h1>
            <span class="price-tag" style="font-size:18px;"><?php echo format_price($product['price']); ?></span>

            <p style="margin-top:20px; color:#4a4a4a;"><?php echo nl2br(e($product['description'])); ?></p>

            <?php if ($product['stock'] > 0): ?>
                <p style="font-size:13px; color:#1F6B3A; font-weight:600;">✓ In stock (<?php echo $product['stock']; ?> available)</p>
            <?php else: ?>
                <p style="font-size:13px; color:#A8362A; font-weight:600;">Currently sold out</p>
            <?php endif; ?>

            <div class="qty-selector">
                <button type="button" class="qty-minus">−</button>
                <input type="text" class="qty-input" value="1" readonly>
                <button type="button" class="qty-plus">+</button>
            </div>

            <div class="product-detail-actions">
                <button class="btn btn-primary add-to-cart-btn" data-id="<?php echo $product['id']; ?>" <?php echo $product['stock'] == 0 ? 'disabled' : ''; ?>>
                    <?php echo $product['stock'] == 0 ? 'Sold Out' : 'Add to Cart'; ?>
                </button>
                <a href="cart.php" class="btn btn-outline" style="margin-left:10px;">View Cart</a>
            </div>
        </div>
    </div>
</section>

<?php if ($relatedResult->num_rows > 0): ?>
<section class="section container">
    <div class="section-head"><h2>You might also like</h2></div>
    <div class="product-grid">
        <?php while ($p = $relatedResult->fetch_assoc()): ?>
            <div class="product-card">
                <a href="product.php?slug=<?php echo e($p['slug']); ?>">
                    <img class="product-thumb" src="<?php echo e($p['image']); ?>" alt="<?php echo e($p['name']); ?>">
                </a>
                <div class="product-body">
                    <a href="product.php?slug=<?php echo e($p['slug']); ?>">
                        <div class="product-name"><?php echo e($p['name']); ?></div>
                    </a>
                    <span class="price-tag"><?php echo format_price($p['price']); ?></span>
                    <div class="product-actions">
                        <button class="btn btn-primary add-to-cart-btn" data-id="<?php echo $p['id']; ?>">Add to Cart</button>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
