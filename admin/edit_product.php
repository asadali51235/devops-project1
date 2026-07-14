<?php
require_once 'includes/guard.php';

$pageTitle = 'Edit Product';
$activeNav = 'products';
$error = '';

$id = (int) ($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();

if (!$product) {
    redirect('products.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $categoryId = (int) ($_POST['category_id'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $image = trim($_POST['image'] ?? '') ?: $product['image'];

    if (!$name || !$categoryId || $price <= 0) {
        $error = 'Please fill in name, category and a valid price.';
    } else {
        $upd = $conn->prepare("UPDATE products SET category_id=?, name=?, description=?, price=?, stock=?, image=? WHERE id=?");
        $upd->bind_param('issdisi', $categoryId, $name, $description, $price, $stock, $image, $id);
        $upd->execute();
        redirect('products.php');
    }
    $product = array_merge($product, $_POST);
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name");

include 'includes/header.php';
?>

<div class="section-head"><h2>Edit Product</h2></div>

<?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

<div class="form-card wide" style="margin:0;">
    <form method="POST">
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" required value="<?php echo e($product['name']); ?>">
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Category</label>
                <select name="category_id" required>
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $c['id']; ?>" <?php echo $c['id'] == $product['category_id'] ? 'selected' : ''; ?>><?php echo e($c['name']); ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Price (Rs.)</label>
                <input type="number" step="0.01" name="price" required value="<?php echo e($product['price']); ?>">
            </div>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Stock Quantity</label>
                <input type="number" name="stock" required value="<?php echo e($product['stock']); ?>">
            </div>
            <div class="form-group">
                <label>Image URL</label>
                <input type="text" name="image" value="<?php echo e($product['image']); ?>">
            </div>
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="4"><?php echo e($product['description']); ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="products.php" class="btn btn-outline">Cancel</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>
