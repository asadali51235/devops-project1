<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';
$pageTitle = 'Order Confirmed';

$orderId = (int) ($_GET['order_id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->bind_param('i', $orderId);
$stmt->execute();
$order = $stmt->get_result()->fetch_assoc();

if (!$order) {
    redirect('index.php');
}

$itemsStmt = $conn->prepare("SELECT * FROM order_items WHERE order_id = ?");
$itemsStmt->bind_param('i', $orderId);
$itemsStmt->execute();
$orderItems = $itemsStmt->get_result();

include 'includes/header.php';
?>

<section class="section container">
    <div class="empty-state" style="max-width:600px; margin:0 auto;">
        <div class="icon">🎉</div>
        <h2>Order Placed Successfully!</h2>
        <p>Thank you, <?php echo e($order['full_name']); ?>. Your order <strong>#<?php echo $order['id']; ?></strong> has been received and is being processed.</p>
    </div>

    <div class="summary-box" style="max-width:600px; margin:20px auto;">
        <h3>Order Details</h3>
        <?php while ($item = $orderItems->fetch_assoc()): ?>
            <div class="summary-row">
                <span><?php echo e($item['product_name']); ?> × <?php echo $item['quantity']; ?></span>
                <span><?php echo format_price($item['price'] * $item['quantity']); ?></span>
            </div>
        <?php endwhile; ?>
        <div class="summary-row total"><span>Total</span><span><?php echo format_price($order['total']); ?></span></div>
        <p style="margin-top:14px; font-size:13px; color:#6b6b6b;">
            Payment: <?php echo $order['payment_method'] === 'cod' ? 'Cash on Delivery' : 'Bank Transfer'; ?><br>
            Delivering to: <?php echo e($order['address']); ?>, <?php echo e($order['city']); ?>
        </p>
    </div>

    <div style="text-align:center;">
        <a href="index.php" class="btn btn-primary">Continue Shopping</a>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
