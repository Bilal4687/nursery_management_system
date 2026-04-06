<?php
// Include your database connection file here
include '../../../config/database.php';

// Initialize response array
$response = array();

// Check if lot_sg_id and new_status are set in the POST request
if (isset($_POST['lot_sg_id'], $_POST['new_status'])) {
    // Sanitize the input to prevent SQL injection
    $lot_sg_id = mysqli_real_escape_string($conn, $_POST['lot_sg_id']);
    $new_status = mysqli_real_escape_string($conn, $_POST['new_status']);

    // Update the new_status in the database
    $update_query = "UPDATE lot_sg SET lot_status = '$new_status' WHERE lot_sg_id = $lot_sg_id";

    // Execute the update query
    if (mysqli_query($conn, $update_query)) {
        // If update successful, set success message in response
        $response['status'] = "success";
        $response['message'] = "Lot status updated successfully";
    } else {
        // If update fails, set error message in response
        $response['status'] = "error";
        $response['message'] = "Error updating lot status: " . mysqli_error($conn);
    }
} else {
    // If lot_sg_id or new_status is not set in the POST request, set error message in response
    $response['status'] = "error";
    $response['message'] = "lot_sg_id or new_status is not set";
}

// Close the database connection if needed
mysqli_close($conn);

// Send response as JSON
echo json_encode($response);
