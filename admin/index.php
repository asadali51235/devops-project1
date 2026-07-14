<?php
require_once 'includes/guard.php';

$pageTitle = 'Dashboard';
$activeNav = 'dashboard';

$totalProducts = $conn->query("SELECT COUNT(*) c FROM products")->fetch_assoc()['c'];
$totalOrders = $conn->query("SELECT COUNT(*) c FROM orders")->fetch_assoc()['c'];
$totalRevenue = $conn->query("SELECT COALESCE(SUM(total),0) s FROM orders WHERE status != 'cancelled'")->fetch_assoc()['s'];
$pendingOrders = $conn->query("SELECT COUNT(*) c FROM orders WHERE status = 'pending'")->fetch_assoc()['c'];

$recentOrders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 6");

include 'includes/header.php';
?>

<div class="section-head"><h2>Dashboard</h2></div>

<div class="stat-cards">
    <div class="stat-card"><div class="num"><?php echo $totalProducts; ?></div><div class="label">Total Products</div></div>
    <div class="stat-card"><div class="num"><?php echo $totalOrders; ?></div><div class="label">Total Orders</div></div>
    <div class="stat-card"><div class="num"><?php echo format_price($totalRevenue); ?></div><div class="label">Total Revenue</div></div>
    <div class="stat-card"><div class="num"><?php echo $pendingOrders; ?></div><div class="label">Pending Orders</div></div>
</div>

<h3 style="margin-bottom:14px;">Recent Orders</h3>
<table class="data-table">
    <thead><tr><th>Order #</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
    <tbody>
        <?php while ($o = $recentOrders->fetch_assoc()): ?>
        <tr>
            <td>#<?php echo $o['id']; ?></td>
            <td><?php echo e($o['full_name']); ?></td>
            <td><?php echo format_price($o['total']); ?></td>
            <td><span class="badge-status badge-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span></td>
            <td><?php echo date('d M Y', strtotime($o['created_at'])); ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>
