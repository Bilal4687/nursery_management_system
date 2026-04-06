<?php
// Include your database configuration file
require_once '../../../../config/database.php';

// Check if the parent category ID is provided in the POST request
if (isset($_POST['parentCategoryId'])) {
    $parentCategoryId = $_POST['parentCategoryId'];

    // Prepare and execute the SQL query to fetch child categories based on the provided parent category ID
    // $query = "SELECT * FROM items_master WHERE category_id = ?";
    $query = "SELECT * FROM items_categories WHERE parent_category_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $parentCategoryId);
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
