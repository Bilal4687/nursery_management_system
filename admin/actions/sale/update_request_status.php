<?php
// Include your database connection file
require '../../../config/database.php'; // Include your database connection here

// Check if the request method is POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the request ID and new status value from the POST data
    $request_id = $_POST['id'];
    $new_status = $_POST['value'];

    // Perform any necessary validation on the input data here

    // Check if the new status is "Demand Approved" or "Return Approved"
    if ($new_status == "Demand Approved" || $new_status == "Return Approved") {
        // Get the request details from the database
        $sql = "SELECT * FROM request WHERE request_id = '$request_id'";
        $result = $conn->query($sql);

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Check if the request is for "Demand" or "Return"
            if ($row['request_for'] == "Demand") {
                // Update the quantity_in_stock in the items_master table based on the request type
                $quantity_requested = $row['quantity_requested'];
                $item_id = $row['item_id'];
                $sql_update = "UPDATE items_master SET quantity_in_stock = quantity_in_stock - $quantity_requested WHERE item_id = $item_id";
                $conn->query($sql_update);
            } elseif ($row['request_for'] == "Return") {
                // Add the item_returned to the current quantity_in_stock
                $item_returned = $row['item_returned'];
                $item_id = $row['item_id'];
                $sql_update = "UPDATE items_master SET quantity_in_stock = quantity_in_stock + $item_returned WHERE item_id = $item_id";
                $conn->query($sql_update);
            }
        }
    }

    // Update the request status in the database
    $sql = "UPDATE request SET request_status = '$new_status' WHERE request_id = $request_id";

    if ($conn->query($sql) === TRUE) {
        // Return a success message
        echo "Request status updated successfully!";
    } else {
        // Return an error message
        echo "Failed to update request status!";
    }

    // Close the database connection
    $conn->close();
} else {
    // If the request method is not POST, return an error message
    echo "Invalid request method!";
}
?>
