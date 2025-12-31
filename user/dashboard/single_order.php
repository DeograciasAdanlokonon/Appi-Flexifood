<?php
require_once __DIR__ . '/../../database.php';
require_once __DIR__ . '/auth.php';

/*
 |-------------------------------------------------
 | 1. Validate order_id from URL
 |-------------------------------------------------
 */
if (!isset($_GET['order_id']) || !is_numeric($_GET['order_id'])) {
    header('Location: index.php');
    exit;
}

$orderId   = (int) $_GET['order_id'];
$userEmail = $_SESSION['email'];

$pdo = Database::connect();

/*
 |-------------------------------------------------
 | 2. Fetch order summary (SECURE: user-owned only)
 |-------------------------------------------------
 */
$sqlOrder = "
    SELECT
        o.id,
        o.transaction_id,
        o.total_amount,
        o.status,
        o.date_created_gmt
    FROM w2jn_wc_orders o
    WHERE o.id = :order_id
      AND o.billing_email COLLATE utf8mb4_unicode_520_ci = :email
    LIMIT 1
";

$stmt = $pdo->prepare($sqlOrder);
$stmt->execute([
    ':order_id' => $orderId,
    ':email'    => $userEmail
]);

$order = $stmt->fetch();

if (!$order) {
    // Order does not belong to user or does not exist
    header('Location: index.php');
    exit;
}

/*
 |-------------------------------------------------
 | 3. Fetch products in the order
 |-------------------------------------------------
 */
$sqlProducts = "
    SELECT
        opl.product_id,
        opl.product_qty,
        p.post_title AS product_name
    FROM w2jn_wc_order_product_lookup opl
    INNER JOIN w2jn_posts p
        ON opl.product_id = p.ID
    WHERE opl.order_id = :order_id
";

$stmt = $pdo->prepare($sqlProducts);
$stmt->execute([':order_id' => $orderId]);

$products = $stmt->fetchAll();
