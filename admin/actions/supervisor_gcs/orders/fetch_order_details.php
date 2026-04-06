<?php
require_once '../../../../config/database.php';

if (isset($_POST['order_id']) && !empty($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Fetch data from the database based on lot_gcs_id and lot_status

    $query = "SELECT o.order_id,o.created_date, o.customer_name, o.customer_mobile, o.customer_address, o.order_date, o.delivery_date, o.total_amount, o.advance_payment, o.balance, o.order_status, oi.order_item_id, oi.item_id,
    im.item_name,im.category_id, ic.category_name, oi.quantity, oi.price FROM orders o INNER JOIN order_items oi ON o.order_id = oi.order_id 	
    JOIN items_master im ON oi.item_id = im.item_id
    JOIN items_categories ic ON im.category_id = ic.category_id
        WHERE o.order_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if($result){
        $row = $result->fetch_assoc();
        // Convert order_date format
        $formatted_order_date = date('d-M-Y', strtotime($row['order_date']));
        $row['order_date'] = $formatted_order_date;

        // Convert delivery_date format
        $delivery_date_range = $row['delivery_date'];
        $delivery_dates = explode(" - ", $delivery_date_range);
        $formatted_delivery_dates = [];
        foreach ($delivery_dates as $date) {
            $formatted_delivery_dates[] = date('d-M-Y', strtotime($date));
        }
        $formatted_delivery_date_range = implode(" - ", $formatted_delivery_dates);

        $row['delivery_date'] = $formatted_delivery_date_range;
        
        echo json_encode($row);
    }
} else {
    echo 'No ID provided';
}
?>
