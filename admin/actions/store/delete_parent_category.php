<?php
// Check if the request is sent via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include your database connection file
    require_once '../../../config/database.php';

    // Check if the 'id' parameter is set in the POST data
    if (isset($_POST['id'])) {
        // Sanitize the input to prevent SQL injection
        $category_id = mysqli_real_escape_string($conn, $_POST['id']);

        // Delete associated subcategories first
        $sql_delete_subcategories = "DELETE FROM items_categories WHERE parent_category_id = $category_id";
        if (!$conn->query($sql_delete_subcategories)) {
            // Error occurred while deleting subcategories
            echo 'error';
            exit(); // Exit early if an error occurs
        }

        // Perform the deletion query for the parent category
        $sql_delete_parent_category = "DELETE FROM items_categories WHERE category_id = $category_id";
        if ($conn->query($sql_delete_parent_category)) {
            // Deletion successful
            echo 'success';
        } else {
            // Error occurred while deleting parent category
            echo 'error';
        }
    } else {
        // 'id' parameter is not set
        echo 'error';
    }

    // Close the database connection
    $conn->close();
} else {
    // If the request is not sent via POST method, return an error
    echo 'error';
}
?>
