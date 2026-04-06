<?php
// Include your database connection file here
include '../../../config/database.php';

// Check if the category ID is sent via POST
if (isset($_POST['categoryId'])) {
    // Sanitize the input to prevent SQL injection
    $categoryId = $_POST['categoryId'];
    // Perform any additional validation if needed

    // This is old query that fetches multiple item names 
    // $sql = "SELECT im.item_id, im.item_name, im.item_code, im.variation_id, iv.variation_value, iv.variation_type
    // FROM items_master im 
    // JOIN items_variations iv ON im.variation_id = iv.variation_id
    // WHERE category_id = $categoryId";

    $sql = "SELECT 
        im.item_name, im.item_code, im.item_id,
        SUM(im.quantity_in_stock) AS total_quantity
        FROM 
            items_master im
        JOIN 
            items_variations iv ON im.variation_id = iv.variation_id
        WHERE 
            im.category_id = $categoryId
        GROUP BY 
            im.item_name;";

    // Assuming you're using mysqli to execute the query
    $result = mysqli_query($conn, $sql);

    // Check if any rows were returned
    if (mysqli_num_rows($result) > 0) {
        // Initialize an empty string to store the HTML options
        $options = "";

        // Loop through the results to generate options
        while ($row = mysqli_fetch_assoc($result)) {
            // Append each option to the $options string
            // $options .= "<option data-item_name='{$row['item_name']}' data-item_code='{$row['item_code']}'  value=\"{$row['item_id']}\">{$row['item_name']}-{$row['variation_value']} {$row['variation_type']}({$row['item_code']})</option>";
            $options .= "<option data-item_name='{$row['item_name']}' data-item_code='{$row['item_code']}'  value='{$row['item_id']}'>{$row['item_name']}</option>";
        }

        // Echo the options back as the response
        echo $options;
    } else {
        // If no rows were returned, echo a message
        echo "<option disabled>No seed varieties found for this category</option>";
    }
} else {
    // If categoryId is not set, echo an error message
    echo "<option disabled>Error: Category ID is not set</option>";
}

// Close the database connection if needed
mysqli_close($conn);
