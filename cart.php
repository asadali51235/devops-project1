<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';
$pageTitle = 'Your Cart';

if (is_logged_in()) {
    $stmt = $conn->prepare("SELECT c.id AS cart_id, c.quantity, p.* FROM cart c
                             JOIN products p ON p.id = c.product_id
                             WHERE c.user_id = ? ORDER BY c.id DESC");
    $stmt->bind_param('i', $_SESSION['user_id']);
} else {
    $stmt = $conn->prepare("SELECT c.id AS cart_id, c.quantity, p.* FROM cart c
                             JOIN products p ON p.id = c.product_id
                             WHERE c.session_id = ? AND c.user_id IS NULL ORDER BY c.id DESC");
    $stmt->bind_param('s', $_SESSION['cart_sid']);
}
$stmt->execute();
$items = $stmt->get_result();

$subtotal = 0;
$rows = [];
while ($row = $items->fetch_assoc()) {
    $row['line_total'] = $row['quantity'] * $row['price'];
    $subtotal += $row['line_total'];
    $rows[] = $row;
}

include 'includes/header.php';
?>

<section class="section container">
    <div class="section-head"><h2>Your Cart</h2></div>

    <?php if (empty($rows)): ?>
        <div class="empty-state">
            <div class="icon">🛒</div>
            <h3>Your cart is empty</h3>
            <p>Browse our products and add something you like.</p>
            <a href="index.php" class="btn btn-primary" style="margin-top:14px;">Continue Shopping</a>
        </div>
    <?php else: ?>
        <div style="display:grid; grid-template-columns: 2fr 1fr; gap: 30px; align-items:start;">
            <table class="data-table">
                <thead>
                    <tr><th>Product</th><th>Price</th><th>Qty</th><th>Total</th><th></th></tr>
                </thead>
                <tbody>
                    <?php foreach ($rows as $row): ?>
                    <tr data-cart-id="<?php echo $row['cart_id']; ?>">
                        <td>
                            <div class="cart-product">
                                <img src="<?php echo e($row['image']); ?>" alt="">
                                <a href="product.php?slug=<?php echo e($row['slug']); ?>"><?php echo e($row['name']); ?></a>
                            </div>
                        </td>
                        <td><?php echo format_price($row['price']); ?></td>
                        <td>
                            <input type="number" class="cart-qty-input" min="1" max="<?php echo $row['stock']; ?>"
                                   value="<?php echo $row['quantity']; ?>" style="width:60px; padding:6px;">
                        </td>
                        <td class="line-total"><?php echo format_price($row['line_total']); ?></td>
                        <td><a href="#" class="remove-link">Remove</a></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <div class="summary-box">
                <h3>Order Summary</h3>
                <div class="summary-row"><span>Subtotal</span><span id="cart-subtotal"><?php echo format_price($subtotal); ?></span></div>
                <div class="summary-row"><span>Delivery</span><span>Calculated at checkout</span></div>
                <div class="summary-row total"><span>Total</span><span id="cart-total"><?php echo format_price($subtotal); ?></span></div>
                <a href="checkout.php" class="btn btn-primary btn-block" style="margin-top:16px;">Proceed to Checkout</a>
                <a href="index.php" class="btn btn-outline btn-block" style="margin-top:10px;">Continue Shopping</a>
            </div>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
