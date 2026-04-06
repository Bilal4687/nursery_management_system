<?php
// Include your database configuration file
require_once '../../../../config/database.php';

// Check if the lot_sg_id is received via POST request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['lot_sg_id'])) {
    // Sanitize the lot_sg_id value
    $lotSgId = $_POST['lot_sg_id'];

    // Prepare and execute the SQL query to fetch data based on lot_sg_id
    $query = "SELECT sg.lot_sg_id, sg.sowing_date, sg.order_id, sg.item_id, sg.lot_no, sg.tray_item_id, sg.tray_quantity_requested, sg.lot_status, sg.total_production,
        im.item_id, im.item_name, im.category_id, im.variation_id, 
        ic.category_name, im2.item_name as tray_name,
        iv.variation_type, iv.variation_value
        FROM lot_sg sg
        JOIN items_master im ON sg.item_id = im.item_id
        JOIN items_categories ic ON im.category_id = ic.category_id
        JOIN items_variations iv ON im.variation_id = iv.variation_id 
        JOIN items_master im2 ON sg.tray_item_id = im2.item_id
        WHERE lot_sg_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $lotSgId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a row is fetched
    if ($row = $result->fetch_assoc()) {
        // Return the fetched data as JSON response
        echo json_encode($row);
    } else {
        // If no data is found, return an empty JSON response
        echo json_encode([]);
    }
} else {
    // If lot_sg_id is not received or invalid, return an empty JSON response
    echo json_encode([]);
}
?>
