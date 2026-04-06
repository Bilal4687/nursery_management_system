<?php

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection file
    require '../../../config/database.php';

    // Validate input
    $parent_category_name = trim($_POST["parent_category_name"]);

    // Check if category name is empty
    if (empty($parent_category_name)) {
        $error = "Parent category name is required.";
    } else {
        // Prepare SQL statement to update parent category name
        $sql = "UPDATE items_categories SET category_name = '$parent_category_name' WHERE category_id = {$_POST['category_id']}";

        // Attempt to execute the SQL statement
        if (mysqli_query($conn, $sql)) {
            // Set a success message
            $_SESSION['status'] = "Parent Category Updated!";
            $_SESSION['status_code'] = "success";
            // Redirect to the page where the user came from
            header("Location: ../../categories.php");
            exit();
        } else {
            $error = "Error updating parent category name: " . mysqli_error($conn);
        }
    }

    // Close connection
    mysqli_close($conn);
}
?>
