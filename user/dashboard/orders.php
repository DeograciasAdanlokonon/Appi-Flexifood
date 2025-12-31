<?php
/**
 * orders.php
 *
 * This file fetches all orders made by the currently logged-in user
 * by joining:
 * - appi_user
 * - w2jn_wc_orders
 * - w2jn_wc_order_product_lookup
 * - w2jn_posts
 *
 * It returns an array $orders that can be used in index.php
 */

require_once __DIR__ . './../../database.php';

$orders = [];

try {
    // 1. Get PDO connection
    $pdo = Database::connect();

    // 2. Get logged-in user's email from session
    $userEmail = $_SESSION['email'];

    /**
     * 3. SQL QUERY EXPLANATION
     *
     * - appi_user.email = w2jn_wc_orders.billing_email
     *   → ensures we only fetch orders belonging to the logged-in user
     *
     * - w2jn_wc_orders.id = w2jn_wc_order_product_lookup.order_id
     *   → links orders to their products
     *
     * - w2jn_wc_order_product_lookup.product_id = w2jn_posts.ID
     *   → fetches the product name from WordPress posts table
     *
     * We only select the columns required for the dashboard.
     */
      $sql = "
        SELECT
            o.id AS order_id,            -- Added order_id for links
            o.transaction_id,
            opl.product_id,
            opl.product_qty,
            o.total_amount,
            o.status,
            o.date_created_gmt,
            p.post_title AS product_name
        FROM appi_user u
        INNER JOIN w2jn_wc_orders o
            ON u.email COLLATE utf8mb4_unicode_520_ci = o.billing_email
        INNER JOIN w2jn_wc_order_product_lookup opl
            ON o.id = opl.order_id
        INNER JOIN w2jn_posts p
            ON opl.product_id = p.ID
        WHERE u.email COLLATE utf8mb4_unicode_520_ci = :email
        ORDER BY o.date_created_gmt DESC
    ";



    // 4. Prepare and execute the query securely
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':email' => $userEmail
    ]);

    // 5. Fetch all orders as associative array
    $orders = $stmt->fetchAll();

} catch (PDOException $e) {
    // In production, log this instead of displaying it
    $orders = [];
}
