<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection file
    require '../../../config/database.php';

    // Validate input
    $item_code = $_POST["item_code"];
    $item_name = trim($_POST["item_name"]);
    $parent_category = $_POST["parent_category"];
    $sub_category = $_POST["sub_category"];
    $variety = $_POST["variety"];
    $variation_value = $_POST["variation_value"];
    $quantity_in_stock = $_POST["quantity_in_stock"];
    $date_of_manufacture = $_POST["date_of_manufacture"];
    $expiry_date = $_POST["expiry_date"];

    // Prepare and execute SQL statement to insert item master data
    $sql = "INSERT INTO items_master (item_code, item_name, category_id, variation_id, quantity_in_stock, date_of_manufacture, expiry_date) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    if ($stmt) {
        // Bind parameters to the prepared statement
        mysqli_stmt_bind_param($stmt, "ssiidss", $item_code, $item_name, $sub_category, $variation_value, $quantity_in_stock, $date_of_manufacture, $expiry_date);

        // Attempt to execute the prepared statement
        if (mysqli_stmt_execute($stmt)) {
            // Set a success message
            $_SESSION['status'] = "Item master data saved successfully!";
            $_SESSION['status_code'] = "success"; 
            header('Location: ../../inventory_management.php'); // Redirect to the appropriate page after insertion
            exit();
        } else {
            // Error occurred while executing the statement
            echo "Error: " . mysqli_error($conn);
        }

        // Close statement
        mysqli_stmt_close($stmt);
    } else {
        // Error occurred while preparing the statement
        echo "Error: " . mysqli_error($conn);
    }

    // Close connection
    mysqli_close($conn);
}
?>
