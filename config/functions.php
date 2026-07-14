<?php
/**
 * Small shared helpers used across the site.
 */

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function current_cart_key() {
    // Logged in users keep a cart tied to their account; guests use the session id.
    return is_logged_in() ? $_SESSION['user_id'] : $_SESSION['cart_sid'];
}

function cart_count($conn) {
    if (is_logged_in()) {
        $stmt = $conn->prepare("SELECT COALESCE(SUM(quantity),0) AS c FROM cart WHERE user_id = ?");
        $stmt->bind_param('i', $_SESSION['user_id']);
    } else {
        $stmt = $conn->prepare("SELECT COALESCE(SUM(quantity),0) AS c FROM cart WHERE session_id = ? AND user_id IS NULL");
        $stmt->bind_param('s', $_SESSION['cart_sid']);
    }
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    return (int) $res['c'];
}

function format_price($price) {
    return 'Rs. ' . number_format($price, 0);
}

function redirect($path) {
    header("Location: $path");
    exit;
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
