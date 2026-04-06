<?php

require '../../../config/database.php';

// Ensure the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the raw POST data
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    // Get the customer ID from the request
    $customer_id = isset($data['customer_id']) ? $data['customer_id'] : '';

    if (!empty($customer_id)) {
        // Escape user input for security
        $customer_id = mysqli_real_escape_string($conn, $customer_id);

        // Prepare SQL query to delete the customer
        $delete_query = "DELETE FROM customers WHERE customer_id = '$customer_id'";

        // Execute the query
        if (mysqli_query($conn, $delete_query)) {
            // Return success response
            echo json_encode(['success' => true, 'message' => 'Customer deleted successfully!']);
        } else {
            // Return error response
            echo json_encode(['success' => false, 'message' => 'Error deleting customer. Please try again.']);
        }
    } else {
        // Return error response for missing customer ID
        echo json_encode(['success' => false, 'message' => 'Invalid customer ID.']);
    }
} else {
    // Return error response for invalid request method
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}

// Close the database connection
mysqli_close($conn);
?>