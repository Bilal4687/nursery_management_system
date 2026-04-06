<?php
require '../../../config/database.php'; // Include your database connection here

// Check if the category ID is set and not empty
if(isset($_POST['category_id']) && !empty($_POST['category_id'])) {
    // Sanitize the input to prevent SQL injection
    $category_id = $_POST['category_id'];

    // Prepare and execute the SQL query to fetch varieties based on the selected category
    $sql = "SELECT * FROM varieties WHERE category_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $category_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any varieties found
    if($result->num_rows > 0) {
        // Initialize an array to store the fetched varieties
        $varieties = array();

        // Loop through the result set and add each variety to the array
        while($row = $result->fetch_assoc()) {
            $varieties[] = $row;
        }

        // Return the array of varieties as JSON data
        echo json_encode(array('success' => true, 'varieties' => $varieties));
    } else {
        // If no varieties are found, return an error message
        echo json_encode(array('success' => false, 'message' => 'No varieties found for the selected category.'));
    }
} else {
    // If category ID is not set or empty, return an error message
    echo json_encode(array('success' => false, 'message' => 'Category ID is missing or empty.'));
}

// Close the database connection
$stmt->close();
$conn->close();
