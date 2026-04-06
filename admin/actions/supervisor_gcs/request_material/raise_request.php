<?php
// Include your database configuration file
require_once '../../../../config/database.php';

// Check if the form data is submitted via POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Gather data from the form fields
    //$shed = $_SESSION['unit'] ;
    $shed = $_SESSION['unit'] ?? ''; // Assuming shed is stored in session
    $itemId = $_POST['product_variation'];
    $request_for = "Demand"; // Current date and time
    $quantityRequested = $_POST['quantity_requested'];
    $ramainingQuantity = $_POST['quantity_requested'];
    $supervisorUserId = $_SESSION['user_id'];
    $lotNumbers = $_POST['lot_number']; // Assuming this is an array of selected lot numbers
    $serializedLotNumbers = implode(', ', $lotNumbers); // Serialize the array
    // Prepare and execute the SQL query to insert the request data into the request table
    $query = "INSERT INTO request (shed, item_id, lot_no, request_for, quantity_requested, item_remaining, supervisor_user_id, request_status) VALUES (?, ?, ?, ?, ?, ?, ?,'Demand Pending')";
    $stmt = $conn->prepare($query);

    // Bind parameters
    $stmt->bind_param("sissiii", $shed, $itemId, $serializedLotNumbers, $request_for, $quantityRequested, $ramainingQuantity, $supervisorUserId);
    
    // Execute the query
    if ($stmt->execute()) {
        // Get the ID of the last inserted row
        $lastInsertedRequestId = $stmt->insert_id;
        
        // Close the prepared statement
        $stmt->close();
        
        // Now, prepare and execute the SQL query to insert data into request__item_used table
        
      
         // Current date and time
        
        // Prepare the SQL query
        $query = "INSERT INTO request__item_used (request_id, lot_no) VALUES (?, ?)";
        $stmt = $conn->prepare($query);
        
        // Bind parameters and execute the statement for each lot number
        foreach ($lotNumbers as $lotNumber) {
            $stmt->bind_param("is", $lastInsertedRequestId, $lotNumber);
            $stmt->execute();
        }
        
        // Close the prepared statement
        $stmt->close();
        
        // Return a success message as JSON response
        echo json_encode(array("success" => true));
    } else {
        // Return an error message as JSON response
        echo json_encode(array("success" => false, "error" => "Failed to execute query: " . $stmt->error));
    }

    // Close the database connection
    $conn->close();
} else {
    // If the request method is not POST, return an error message
    echo json_encode(array("success" => false, "error" => "Invalid request method."));
}
?>
