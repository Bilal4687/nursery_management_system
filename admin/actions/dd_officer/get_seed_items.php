<?php
// Include your database connection file here
include '../../../config/database.php';

// Check if the category ID is sent via POST
if (isset($_POST['categoryId'])) {
    // Sanitize the input to prevent SQL injection
    $categoryId = $_POST['categoryId'];
    // Perform any additional validation if needed

    // Your database query to fetch seed varieties based on the selected category ID
    $sql = "SELECT im.item_id, im.item_name, im.variation_id, iv.variation_value, iv.variation_type
    FROM items_master im 
    JOIN items_variations iv ON im.variation_id = iv.variation_id
    WHERE category_id = $categoryId";

    // Assuming you're using mysqli to execute the query
    $result = mysqli_query($conn, $sql);

    // Check if any rows were returned
    if (mysqli_num_rows($result) > 0) {
        // Initialize an empty string to store the HTML options
        $options = "<option disabled>Select Items</option>";

        // Loop through the results to generate options
        while ($row = mysqli_fetch_assoc($result)) {
            // Append each option to the $options string
            $options .= "<option value=\"{$row['item_id']}\">{$row['item_name']}-{$row['variation_value']} {$row['variation_type']}</option>";
        }

        // Echo the options back as the response
        echo $options;
    } else {
        // If no rows were returned, echo a message
        echo "<option selected disabled>No seed varieties found for this category</option>";
    }
} else {
    // If categoryId is not set, echo an error message
    echo "<option selected disabled>Error: Category ID is not set</option>";
}

// Close the database connection if needed
mysqli_close($conn);
?>
