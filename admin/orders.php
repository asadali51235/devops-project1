<?php
require_once 'includes/guard.php';

$pageTitle = 'Orders';
$activeNav = 'orders';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'], $_POST['status'])) {
    $orderId = (int) $_POST['order_id'];
    $status = $_POST['status'];
    $allowed = ['pending', 'processing', 'shipped', 'delivered', 'cancelled'];
    if (in_array($status, $allowed)) {
        $upd = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $upd->bind_param('si', $status, $orderId);
        $upd->execute();
    }
    redirect('orders.php');
}

$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");

include 'includes/header.php';
?>

<div class="section-head"><h2>Orders</h2></div>

<table class="data-table">
    <thead><tr><th>Order #</th><th>Customer</th><th>Phone</th><th>City</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
        <?php while ($o = $orders->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td><?php echo e($o['full_name']); ?></td>
            <td><?php echo e($o['phone']); ?></td>
            <td><?php echo e($o['city']); ?></td>
            <td><?php echo format_price($o['total']); ?></td>
            <td>
                <form method="POST" style="display:flex; gap:6px; align-items:center;">
                    <input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">
                    <select name="status" onchange="this.form.submit()" style="padding:6px; border-radius:6px; border:1px solid var(--line);">
                        <?php foreach (['pending','processing','shipped','delivered','cancelled'] as $s): ?>
                            <option value="<?php echo $s; ?>" <?php echo $o['status'] === $s ? 'selected' : ''; ?>><?php echo ucfirst($s); ?></option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </td>
            <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>
