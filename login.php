<?php
require_once 'config/db.php';
require_once 'config/functions.php';

$base = '';
$pageTitle = 'Login';
$error = '';

if (is_logged_in()) {
    redirect('account.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];

        // Merge any guest cart into the account
        $merge = $conn->prepare("UPDATE cart SET user_id = ? WHERE session_id = ? AND user_id IS NULL");
        $merge->bind_param('is', $user['id'], $_SESSION['cart_sid']);
        $merge->execute();

        redirect($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    } else {
        $error = 'Incorrect email or password.';
    }
}

include 'includes/header.php';
?>

<div class="form-card">
    <h2>Welcome back</h2>
    <?php if ($error): ?><div class="alert alert-error"><?php echo e($error); ?></div><?php endif; ?>

    <form method="POST" class="needs-validation">
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required value="<?php echo e($_POST['email'] ?? ''); ?>">
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn btn-primary btn-block">Log In</button>
    </form>
    <p style="margin-top:16px; font-size:14px; text-align:center;">Don't have an account? <a href="register.php" style="color:var(--teal); font-weight:600;">Register</a></p>
    <p style="margin-top:8px; font-size:12px; text-align:center; color:#999;">Admin demo login: admin@bazario.pk / admin123</p>
</div>

<?php include 'includes/footer.php'; ?>
