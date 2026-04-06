<?php
// Include your database configuration file
require_once '../../../../config/database.php';

// Check if the itemId is sent via POST request
if(isset($_POST['itemId'])) {
    // Sanitize the input to prevent SQL injection
    $itemId = mysqli_real_escape_string($conn, $_POST['itemId']);

    // Prepare and execute the SQL query to fetch the quantity_in_stock based on the itemId
    $query = "SELECT quantity_in_stock FROM items_master WHERE item_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0) {
        // Fetch the quantity_in_stock from the result set
        $row = $result->fetch_assoc();
        $quantity_in_stock = $row['quantity_in_stock'];

        // Return the quantity_in_stock as a JSON response
        echo json_encode(array("quantity_in_stock" => $quantity_in_stock));
    } else {
        // If no rows are returned, return an error message
        echo json_encode(array("error" => "No quantity_in_stock found for the selected item."));
    }

    // Close the prepared statement and database connection
    $stmt->close();
    $conn->close();
} else {
    // If itemId is not provided, return an error message
    echo json_encode(array("error" => "item ID is missing."));
}
?>
