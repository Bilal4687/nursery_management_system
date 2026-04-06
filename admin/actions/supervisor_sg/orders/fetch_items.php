<?php
// Include your database connection file
require_once '../../../../config/database.php';

// Check if the category ID is provided in the POST data
if (isset($_POST['category_id'])) {
    // Retrieve the category ID from the POST data
    $category_id = $_POST['category_id'];

    // Prepare and execute the SQL query to fetch items based on the category ID
    // $sql = "SELECT item_id, item_name FROM items_master WHERE category_id = ?";
    // $sql = "SELECT item_id, item_name FROM items_master WHERE category_id = ? GROUP BY item_name;";
    $sql = "SELECT item_id, item_name, item_code FROM items_master WHERE category_id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Initialize an array to store the fetched items
    $items = array();

    // Check if items are found
    if ($result->num_rows > 0) {
        // Fetch items and add them to the array
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }
    }

    // Close the database connection
    $stmt->close();
    $conn->close();

    // Return the items array as JSON data
    echo json_encode($items);
} else {
    // If the category ID is not provided, return an error message
    echo json_encode(array('error' => 'Category ID not provided'));
}
?>
