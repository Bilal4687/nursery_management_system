<?php
// Include your database configuration file
require_once '../../../../config/database.php';

// Check if the form data is submitted via POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Gather data from the form fields
    $requestId = $_POST['request_id'];
    $remainingQuantity = $_POST['remaining_quantity'];
    $updateRemainingQuantity = $remainingQuantity - $remainingQuantity;
    
    // Prepare the SQL query to update the record in the request table
    $query = "UPDATE request SET request_for = 'Return', request_status = 'Return Pending', item_returned = ?, item_remaining = ? WHERE request_id = ?";
    $stmt = $conn->prepare($query);

    // Check if the prepare() function succeeded
    if ($stmt === false) {
        // Output the error message and terminate the script
        die("Error in preparing SQL statement: " . $conn->error);
    }
    
    // Bind parameters  
    $bindResult = $stmt->bind_param("iii",  $remainingQuantity, $updateRemainingQuantity, $requestId);
    
    // Check if the bind_param() function succeeded
    if ($bindResult === false) {
        // Output the error message and terminate the script
        die("Error in binding parameters: " . $stmt->error);
    }
    
    // Execute the query
    $executeResult = $stmt->execute();
    
    // Check if the execution succeeded
    if ($executeResult === false) {
        // Output the error message and terminate the script
        die("Error in executing query: " . $stmt->error);
    }

    // Return a success message as JSON response
    echo json_encode(array("success" => true));

    // Close the prepared statement and database connection
    $stmt->close();
    $conn->close();
} else {
    // If the request method is not POST, return an error message
    echo json_encode(array("success" => false, "error" => "Invalid request method."));
}
?>
