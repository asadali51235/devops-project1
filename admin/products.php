<?php
require_once 'includes/guard.php';

$pageTitle = 'Products';
$activeNav = 'products';

if (isset($_GET['delete'])) {
    $delId = (int) $_GET['delete'];
    $del = $conn->prepare("DELETE FROM products WHERE id = ?");
    $del->bind_param('i', $delId);
    $del->execute();
    redirect('products.php');
}

$products = $conn->query("SELECT p.*, c.name AS category_name FROM products p
                           JOIN categories c ON c.id = p.category_id
                           ORDER BY p.created_at DESC");

include 'includes/header.php';
?>

<div class="section-head">
    <h2>Products</h2>
    <a href="add_product.php" class="btn btn-primary">+ Add Product</a>
</div>

<table class="data-table">
    <thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price</th><th>Stock</th><th>Actions</th></tr></thead>
    <tbody>
        <?php while ($p = $products->fetch_assoc()): ?>
        <tr>
            <td><img src="<?php echo e($p['image']); ?>" style="width:44px;height:44px;object-fit:cover;border-radius:6px;"></td>
            <td><?php echo e($p['name']); ?></td>
            <td><?php echo e($p['category_name']); ?></td>
            <td><?php echo format_price($p['price']); ?></td>
            <td><?php echo $p['stock']; ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $p['id']; ?>" style="color:var(--teal); font-weight:600;">Edit</a>
                &nbsp;|&nbsp;
                <a href="products.php?delete=<?php echo $p['id']; ?>" style="color:var(--coral); font-weight:600;"
                   onclick="return confirm('Delete this product?');">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include 'includes/footer.php'; ?>
