<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';
$pageTitle = 'My Account';

if (!is_logged_in()) {
    redirect('login.php');
}

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$orders = $stmt->get_result();

include 'includes/header.php';
?>

<section class="section container">
    <div class="section-head"><h2>My Orders</h2></div>

    <?php if ($orders->num_rows === 0): ?>
        <div class="empty-state">
            <div class="icon">📦</div>
            <h3>No orders yet</h3>
            <p>Once you place an order, it will show up here.</p>
            <a href="index.php" class="btn btn-primary" style="margin-top:14px;">Start Shopping</a>
        </div>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr><th>Order #</th><th>Date</th><th>Total</th><th>Status</th></tr>
            </thead>
            <tbody>
                <?php while ($o = $orders->fetch_assoc()): ?>
                <tr>
                    <td>#<?php echo $o['id']; ?></td>
                    <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
                    <td><?php echo format_price($o['total']); ?></td>
                    <td><span class="badge-status badge-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
