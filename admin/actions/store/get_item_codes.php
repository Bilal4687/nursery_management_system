<?php
require '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the itemName and requestId from the POST request
    $itemName = $_POST['itemName'];
    $requestId = $_POST['requestId'];

    // Query to fetch item_codes and quantity_in_stock based on item_name
    $sql = "SELECT item_id, item_code, quantity_in_stock
            FROM items_master 
            WHERE item_name = ? AND quantity_in_stock > 0;";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $itemName); // Bind itemName as a string
    $stmt->execute();
    $result = $stmt->get_result();

    $itemCodes = array();
    while ($row = $result->fetch_assoc()) {
        $itemCodes[] = $row;
    }

    // Query to fetch quantity_requested based on request_id
    $sql_quantity_requested = "SELECT quantity_requested 
                               FROM request 
                               WHERE request_id = ?";

    $stmt = $conn->prepare($sql_quantity_requested);
    $stmt->bind_param("i", $requestId); // Bind requestId as an integer
    $stmt->execute();
    $result_quantity_requested = $stmt->get_result();

    $quantityRequested = array();
    while ($row = $result_quantity_requested->fetch_assoc()) {
        $quantityRequested[] = $row;
    }

    // Return the fetched item codes and quantity requested as JSON
    $response = array(
        'itemCodes' => $itemCodes,
        'quantityRequested' => $quantityRequested
    );
    echo json_encode($response);
}
?>
