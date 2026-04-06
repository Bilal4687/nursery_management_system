<?php
// Include your database connection file here
include '../../../config/database.php';

// Check if the item ID is sent via POST
if (isset($_POST['cocoitemId'])) {
    // Sanitize the input to prevent SQL injection
    $cocoitemId = $_POST['cocoitemId'];
    // Perform any additional validation if needed

    // Your database query to fetch seed packet sizes based on the selected item ID
    $sql = "SELECT im.variation_id, im.quantity_in_stock, iv.variation_value, iv.variation_type
    FROM items_master im 
    JOIN items_variations iv ON im.variation_id = iv.variation_id
    WHERE item_id = $cocoitemId";

    // Assuming you're using mysqli to execute the query
    $result = mysqli_query($conn, $sql);

    // Check if any rows were returned
    if (mysqli_num_rows($result) > 0) {
        // Initialize an empty string to store the HTML options
        // $options = "";
        $quantity_in_stock = array(); // Initialize an array to store quantities in stock
        $capacity = array(); // Initialize an array to store quantities in stock

        // Loop through the results to generate options
        while ($row = mysqli_fetch_assoc($result)) {
            // Append each option to the $options string
            // $options .= "<option value='{$row['variation_id']}'>{$row['variation_value']} {$row['variation_type']}</option>";
            // Store quantity in stock in the array with variation_id as the key
        $quantity_in_stock[0] = $row['quantity_in_stock'];
        $capacity[0] = $row['variation_value'];
        }

        // Encode both options and quantity_in_stock arrays as JSON
$response = array(
    'quantity_in_stock' => $quantity_in_stock,
    'cococapacity' => $capacity
);

// Echo the JSON-encoded response
echo json_encode($response);
        // Echo the options back as the response
        // echo $options;
        // echo $quantity_in_stock;
    } else {
        // If no rows were returned, echo a message
        echo "<option disabled>No seed packet sizes found for this seed variety</option>";
    }
} else {
    // If itemId is not set, echo an error message
    echo "<option disabled>Error: Item ID is not set</option>";
}

// Close the database connection if needed
mysqli_close($conn);
?>
