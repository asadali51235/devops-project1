<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';
$pageTitle = 'Checkout';

if (is_logged_in()) {
    $stmt = $conn->prepare("SELECT c.id AS cart_id, c.quantity, p.* FROM cart c
                             JOIN products p ON p.id = c.product_id
                             WHERE c.user_id = ?");
    $stmt->bind_param('i', $_SESSION['user_id']);
} else {
    $stmt = $conn->prepare("SELECT c.id AS cart_id, c.quantity, p.* FROM cart c
                             JOIN products p ON p.id = c.product_id
                             WHERE c.session_id = ? AND c.user_id IS NULL");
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

if (empty($rows)) {
    redirect('cart.php');
}

// Pre-fill known details if logged in
$prefill = ['name' => '', 'phone' => '', 'address' => '', 'city' => ''];
if (is_logged_in()) {
    $u = $conn->prepare("SELECT name, phone, address FROM users WHERE id = ?");
    $u->bind_param('i', $_SESSION['user_id']);
    $u->execute();
    $userRow = $u->get_result()->fetch_assoc();
    $prefill['name'] = $userRow['name'];
    $prefill['phone'] = $userRow['phone'];
    $prefill['address'] = $userRow['address'];
}

$delivery = $subtotal >= 5000 ? 0 : 200;
$total = $subtotal + $delivery;

include 'includes/header.php';
?>

<section class="section container">
    <div class="section-head"><h2>Checkout</h2></div>

    <div style="display:grid; grid-template-columns: 1.3fr 1fr; gap:30px; align-items:start;">
        <div class="form-card wide" style="margin:0;">
            <form action="place_order.php" method="POST" class="needs-validation">
                <h3 style="margin-bottom:18px;">Shipping Details</h3>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" required value="<?php echo e($prefill['name']); ?>">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" required value="<?php echo e($prefill['phone']); ?>" placeholder="03xx-xxxxxxx">
                    </div>
                    <div class="form-group">
                        <label>City</label>
                        <input type="text" name="city" required placeholder="e.g. Rawalpindi">
                    </div>
                </div>
                <div class="form-group">
                    <label>Full Address</label>
                    <textarea name="address" rows="3" required><?php echo e($prefill['address']); ?></textarea>
                </div>

                <h3 style="margin:22px 0 12px;">Payment Method</h3>
                <div class="form-group">
                    <label style="display:flex; align-items:center; gap:8px; font-weight:500;">
                        <input type="radio" name="payment_method" value="cod" checked style="width:auto;"> Cash on Delivery
                    </label>
                    <label style="display:flex; align-items:center; gap:8px; font-weight:500; margin-top:8px;">
                        <input type="radio" name="payment_method" value="bank_transfer" style="width:auto;"> Bank Transfer
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-block" style="margin-top:10px;">Place Order — <?php echo format_price($total); ?></button>
            </form>
        </div>

        <div class="summary-box">
            <h3>Order Summary</h3>
            <?php foreach ($rows as $row): ?>
                <div class="summary-row">
                    <span><?php echo e($row['name']); ?> × <?php echo $row['quantity']; ?></span>
                    <span><?php echo format_price($row['line_total']); ?></span>
                </div>
            <?php endforeach; ?>
            <div class="summary-row"><span>Subtotal</span><span><?php echo format_price($subtotal); ?></span></div>
            <div class="summary-row"><span>Delivery</span><span><?php echo $delivery == 0 ? 'Free' : format_price($delivery); ?></span></div>
            <div class="summary-row total"><span>Total</span><span><?php echo format_price($total); ?></span></div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
