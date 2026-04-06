<?php
// Include your database connection file here
include '../../../config/database.php';

// Check if the item ID is sent via POST
if (isset($_POST['itemId'])) {
    // Sanitize the input to prevent SQL injection
    $itemId = $_POST['itemId'];

    // Prepare and execute the query to fetch the item name based on item ID
    $sqlGetItemName = "SELECT item_name FROM items_master WHERE item_id = ?";
    $stmt = $conn->prepare($sqlGetItemName);
    $stmt->bind_param("i", $itemId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $itemName = $row['item_name'];

        // Prepare and execute the query to fetch the total quantity based on item name
        $sql = "SELECT item_name, SUM(quantity_in_stock) AS total_quantity
                FROM items_master
                WHERE item_name = ?
                GROUP BY item_name";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $itemName);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();

            // Prepare the response with item name and total quantity
            $response = array(
                'item_name' => $row['item_name'],
                'total_quantity' => $row['total_quantity']
            );

            // Encode the response as JSON and echo it
            echo json_encode($response);
        } else {
            // If no rows were returned, send an error message
            echo json_encode(array('error' => 'No quantity found for this item name'));
        }
    } else {
        // If no item name was found for the given item ID, send an error message
        echo json_encode(array('error' => 'No item found for this item ID'));
    }
} else {
    // If itemId is not set, send an error message
    echo json_encode(array('error' => 'Item ID is not set'));
}

// Close the database connection
mysqli_close($conn);
?>
