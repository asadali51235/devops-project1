<?php
require_once 'config/db.php';
require_once 'config/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? '';

function subtotal_for_cart($conn) {
    if (is_logged_in()) {
        $stmt = $conn->prepare("SELECT COALESCE(SUM(c.quantity * p.price),0) AS subtotal
                                 FROM cart c JOIN products p ON p.id = c.product_id
                                 WHERE c.user_id = ?");
        $stmt->bind_param('i', $_SESSION['user_id']);
    } else {
        $stmt = $conn->prepare("SELECT COALESCE(SUM(c.quantity * p.price),0) AS subtotal
                                 FROM cart c JOIN products p ON p.id = c.product_id
                                 WHERE c.session_id = ? AND c.user_id IS NULL");
        $stmt->bind_param('s', $_SESSION['cart_sid']);
    }
    $stmt->execute();
    return (float) $stmt->get_result()->fetch_assoc()['subtotal'];
}

if ($action === 'add') {
    $productId = (int) ($_POST['product_id'] ?? 0);
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

    $p = $conn->prepare("SELECT stock FROM products WHERE id = ?");
    $p->bind_param('i', $productId);
    $p->execute();
    $product = $p->get_result()->fetch_assoc();

    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found.']);
        exit;
    }
    if ($product['stock'] < 1) {
        echo json_encode(['success' => false, 'message' => 'This product is sold out.']);
        exit;
    }

    // Does this product already exist in the cart for this session/user?
    if (is_logged_in()) {
        $find = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
        $find->bind_param('ii', $_SESSION['user_id'], $productId);
    } else {
        $find = $conn->prepare("SELECT id, quantity FROM cart WHERE session_id = ? AND user_id IS NULL AND product_id = ?");
        $find->bind_param('si', $_SESSION['cart_sid'], $productId);
    }
    $find->execute();
    $existing = $find->get_result()->fetch_assoc();

    if ($existing) {
        $newQty = min($product['stock'], $existing['quantity'] + $quantity);
        $upd = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
        $upd->bind_param('ii', $newQty, $existing['id']);
        $upd->execute();
    } else {
        $qty = min($product['stock'], $quantity);
        $ins = $conn->prepare("INSERT INTO cart (session_id, user_id, product_id, quantity) VALUES (?, ?, ?, ?)");
        $userId = is_logged_in() ? $_SESSION['user_id'] : null;
        $ins->bind_param('siii', $_SESSION['cart_sid'], $userId, $productId, $qty);
        $ins->execute();
    }

    echo json_encode(['success' => true, 'cart_count' => cart_count($conn)]);
    exit;
}

if ($action === 'update') {
    $cartId = (int) ($_POST['cart_id'] ?? 0);
    $quantity = max(1, (int) ($_POST['quantity'] ?? 1));

    // Make sure this cart row belongs to the current visitor
    if (is_logged_in()) {
        $own = $conn->prepare("SELECT c.id, p.price, p.stock FROM cart c JOIN products p ON p.id = c.product_id WHERE c.id = ? AND c.user_id = ?");
        $own->bind_param('ii', $cartId, $_SESSION['user_id']);
    } else {
        $own = $conn->prepare("SELECT c.id, p.price, p.stock FROM cart c JOIN products p ON p.id = c.product_id WHERE c.id = ? AND c.session_id = ? AND c.user_id IS NULL");
        $own->bind_param('is', $cartId, $_SESSION['cart_sid']);
    }
    $own->execute();
    $row = $own->get_result()->fetch_assoc();

    if (!$row) {
        echo json_encode(['success' => false, 'message' => 'Cart item not found.']);
        exit;
    }

    $quantity = min($quantity, $row['stock']);
    $upd = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
    $upd->bind_param('ii', $quantity, $cartId);
    $upd->execute();

    $lineTotal = $quantity * $row['price'];
    $subtotal = subtotal_for_cart($conn);

    echo json_encode([
        'success' => true,
        'line_total_formatted' => format_price($lineTotal),
        'subtotal_formatted' => format_price($subtotal),
        'cart_count' => cart_count($conn),
    ]);
    exit;
}

if ($action === 'remove') {
    $cartId = (int) ($_POST['cart_id'] ?? 0);

    if (is_logged_in()) {
        $del = $conn->prepare("DELETE FROM cart WHERE id = ? AND user_id = ?");
        $del->bind_param('ii', $cartId, $_SESSION['user_id']);
    } else {
        $del = $conn->prepare("DELETE FROM cart WHERE id = ? AND session_id = ? AND user_id IS NULL");
        $del->bind_param('is', $cartId, $_SESSION['cart_sid']);
    }
    $del->execute();

    $subtotal = subtotal_for_cart($conn);
    echo json_encode([
        'success' => true,
        'subtotal_formatted' => format_price($subtotal),
        'cart_count' => cart_count($conn),
    ]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Unknown action.']);
