<?php
// Database connection
include('../../../../config/database.php');

if (isset($_GET['order_ids'])) {
    $order_ids = $_GET['order_ids'];
    // Ensure order_ids are sanitized, especially if they come from user input
    $order_ids_array = explode(',', $order_ids);
    $order_ids_sanitized = array_map('intval', $order_ids_array); // Convert to integers to prevent SQL injection
    $order_ids_list = implode(',', $order_ids_sanitized);

    $sql = "SELECT oi.order_id, oi.quantity AS order_qty, o.order_status, o.is_today_delivered , o.customer_name, o.customer_mobile
            FROM order_items oi
            LEFT JOIN orders o ON oi.order_id = o.order_id
            WHERE oi.order_id IN ($order_ids_list)";

    $result = $conn->query($sql);
    $orders = [];

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
    }

    echo json_encode($orders); // Return data as JSON
}
?>
