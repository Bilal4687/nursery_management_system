<?php

require_once('../../../../config/database.php');

// Check if the request contains the necessary data
if (isset($_POST['request_id']) && isset($_POST['item_used'])) {
    // Extract request data
    $request_id = $_POST['request_id'];
    $item_used = $_POST['item_used'];

    // Get the current remaining quantity from the database
    $query_select_remaining = "SELECT item_remaining, item_used FROM request WHERE request_id = ?";
    $stmt_select_remaining = $conn->prepare($query_select_remaining);
    $stmt_select_remaining->bind_param("i", $request_id);
    $stmt_select_remaining->execute();
    $stmt_select_remaining->bind_result($remaining_quantity, $used_quantity);
    $stmt_select_remaining->fetch();
    $stmt_select_remaining->close();

    // Calculate the new remaining quantity after deducting the item_used quantity
    $new_remaining_quantity = $remaining_quantity - $item_used;
    $new_used_quantity = $used_quantity + $item_used;

    // Prepare the SQL statement to update item_used and item_remaining columns
    $query_update = "UPDATE request SET item_used = ?, item_remaining = ? WHERE request_id = ?";
    $stmt_update = $conn->prepare($query_update);
    $stmt_update->bind_param("iii", $new_used_quantity, $new_remaining_quantity, $request_id);

    // Execute the update statement
    if ($stmt_update->execute()) {
        // Return a success response
        $response = array("success" => true);
    } else {
        // Return an error response
        $response = array("success" => false, "message" => "Failed to update record.");
    }

    // Close the statement and database connection
    $stmt_update->close();
    $conn->close();

    // Return the JSON response
    header('Content-Type: application/json');
    echo json_encode($response);
} else {
    // Return an error response if the required data is not provided
    $response = array("success" => false, "message" => "Missing request parameters.");
    header('Content-Type: application/json');
    echo json_encode($response);
}
?>
