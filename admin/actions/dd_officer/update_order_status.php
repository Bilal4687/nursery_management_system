<?php
// Include your database connection file here
include '../../../config/database.php';

// Initialize response array
$response = array();

// Check if order_id and new_status are set in the POST request
if (isset($_POST['order_id'], $_POST['new_status'])) {
    // Sanitize the input to prevent SQL injection
    $order_id = mysqli_real_escape_string($conn, $_POST['order_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);

    // Update the new_status in the database
    $update_query = "UPDATE orders SET order_status = '$new_status', updated_at = NOW() WHERE order_id = $order_id";

    // Execute the update query
    if (mysqli_query($conn, $update_query)) {
        // If update successful, set success message in response
        
    $update_delivery_status = "UPDATE delivery SET delivery_status = '$new_status' WHERE order_id = $order_id";
    if (mysqli_query($conn, $update_delivery_status)) {
        $response['status'] = "success";
        $response['message'] = "Lot status updated successfully";
    }
    } else {
        // If update fails, set error message in response
        $response['status'] = "error";
        $response['message'] = "Error updating lot status: " . mysqli_error($conn);
    }
} else {
    // If orders_id or new_status is not set in the POST request, set error message in response
    $response['status'] = "error";
    $response['message'] = "orders_id or new_status is not set";
}

// Close the database connection if needed
mysqli_close($conn);

// Send response as JSON
echo json_encode($response);
