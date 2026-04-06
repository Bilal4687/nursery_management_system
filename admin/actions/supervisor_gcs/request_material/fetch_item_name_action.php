<?php
// Include your database configuration file
require_once '../../../../config/database.php';

// Check if the parent category ID is provided in the POST request
if (isset($_POST['categoryId'])) {
  
    $categoryId = $_POST['categoryId'];
    // Prepare and execute the SQL query to fetch child categories based on the provided parent category ID
    // $query = "SELECT * FROM items_variations WHERE item_id = ?"; This Query Change Bcoz change of db from fayaz
    $query = "SELECT im.item_id, im.item_name, im.quantity_in_stock, im.variation_id, iv.variation_value, iv.variation_type
    FROM items_master im 
    JOIN items_variations iv ON im.variation_id = iv.variation_id
    WHERE category_id = ?";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $categoryId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any rows fetched
    if ($result->num_rows > 0) {
        // Initialize an array to store the fetched child categories
        $childCategories = array();

        // Fetch each row as an associative array and add it to the child categories array
        while ($row = $result->fetch_assoc()) {
            $childCategories[] = $row;
        }

        // Close the prepared statement
        $stmt->close();

        // Return the fetched child categories as a JSON response
        header('Content-Type: application/json');
        echo json_encode($childCategories);
        exit;
    } else {
        // If no child categories found
        echo json_encode(array('error' => 'No child categories found for the provided parent category ID'));
        exit;
    }
} else {
    // If the parent category ID is not provided in the POST request
    echo json_encode(array('error' => 'Parent category ID not provided'));
    exit;
}
?>
