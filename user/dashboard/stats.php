<?php
require_once __DIR__ . './../../database.php';

$email = $_SESSION['email'];
$db = Database::connect();

/**
 * Dashboard statistics query
 */
$sql = "
    SELECT
        COUNT(o.id) AS total_orders,
        COALESCE(SUM(o.total_amount), 0) AS total_spent,
        SUM(CASE WHEN o.total_amount > 0 THEN 1 ELSE 0 END) AS paid_orders,
        SUM(CASE WHEN o.total_amount = 0 THEN 1 ELSE 0 END) AS abandoned_orders
    FROM appi_user u
    INNER JOIN w2jn_wc_orders o
        ON u.email COLLATE utf8mb4_unicode_520_ci = o.billing_email
    WHERE u.email COLLATE utf8mb4_unicode_520_ci = :email
";

$stmt = $db->prepare($sql);
$stmt->execute(['email' => $email]);
$stats = $stmt->fetch(PDO::FETCH_ASSOC);

/**
 * Assign variables for UI usage
 */
$totalOrders     = (int) $stats['total_orders'];
$totalSpent      = (float) $stats['total_spent'];
$paidOrders      = (int) $stats['paid_orders'];
$abandonedOrders = (int) $stats['abandoned_orders'];

Database::disconnect();
