<?php

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection file
    require '../../../config/database.php';

    // Validate input
    $category_id = $_POST["category_id"];
    $category_name = trim($_POST["category_name"]);
    $parent_category_id = $_POST["parent_category_id"];

    // Check if category name is empty
    if (empty($category_name)) {
        $error = "Category name is required.";
    } else {
        // Prepare SQL statement to update category details
        $sql = "UPDATE items_categories SET category_name = '$category_name', parent_category_id = $parent_category_id WHERE category_id = $category_id";

        // Attempt to execute the SQL statement
        if (mysqli_query($conn, $sql)) {
            // Set a success message
            $_SESSION['status'] = "Category Updated!";
            $_SESSION['status_code'] = "success";
            // Redirect to the page where the user came from
            header("Location: ../../categories.php");
            exit();
        } else {
            $error = "Error updating category: " . mysqli_error($conn);
        }
    }

    // Close connection
    mysqli_close($conn);
}
?>
