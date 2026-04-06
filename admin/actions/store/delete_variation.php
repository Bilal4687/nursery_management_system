<?php
// Check if the request is sent via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include your database connection file
    require_once '../../../config/database.php';

    // Check if the 'id' parameter is set in the POST data
    if (isset($_POST['id'])) {
        // Sanitize the input to prevent SQL injection
        $category_id = mysqli_real_escape_string($conn, $_POST['id']);

        // Perform the deletion query
        $sql = "DELETE FROM items_variations WHERE variation_id = $category_id";

        if ($conn->query($sql)) {
            // Deletion successful
            echo 'success';
        } else {
            // Error occurred while deleting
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
