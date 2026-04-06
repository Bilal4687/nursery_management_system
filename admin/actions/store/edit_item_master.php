<?php 

require '../../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if all required fields are set and not empty
    if (isset($_POST['item_id']) && isset($_POST['item_name']) && isset($_POST['sub_category']) && isset($_POST['variation_value']) && isset($_POST['quantity_in_stock']) && isset($_POST['date_of_manufacture']) && isset($_POST['expiry_date'])) {
        
        // Sanitize input data
        $item_id = mysqli_real_escape_string($conn, $_POST['item_id']);
        $item_code = mysqli_real_escape_string($conn, $_POST['item_code']);
        $item_name = mysqli_real_escape_string($conn, $_POST['item_name']);
        $sub_category = mysqli_real_escape_string($conn, $_POST['sub_category']);
        $variation_value = mysqli_real_escape_string($conn, $_POST['variation_value']);
        $quantity_in_stock = mysqli_real_escape_string($conn, $_POST['quantity_in_stock']);
        $date_of_manufacture = mysqli_real_escape_string($conn, $_POST['date_of_manufacture']);
        $expiry_date = mysqli_real_escape_string($conn, $_POST['expiry_date']);

        // Perform SQL update operation
        $sql = "UPDATE items_master SET item_code='$item_code', item_name='$item_name', category_id='$sub_category', variation_id='$variation_value', quantity_in_stock='$quantity_in_stock', date_of_manufacture='$date_of_manufacture', expiry_date='$expiry_date' WHERE item_id='$item_id'";
        
        if (mysqli_query($conn, $sql)) {
            // Set session variables for success message
            $_SESSION['status'] = "Item Master Updated Successfully!";
            $_SESSION['status_code'] = "success";
            // Redirect to the inventory management page
            header("Location: ../../inventory_management.php");
            exit();
        } else {
            // Set session variables for error message
            $_SESSION['status'] = "Error: " . mysqli_error($conn);
            $_SESSION['status_code'] = "error";
            // Redirect to the inventory management page
            header("Location: ../../inventory_management.php");
            exit();
        }
    } else {
        // Set session variables for error message
        $_SESSION['status'] = "All fields are required!";
        $_SESSION['status_code'] = "error";
        // Redirect to the inventory management page
        header("Location: ../../inventory_management.php");
        exit();
    }
} else {
    // Redirect to the inventory management page
    header("Location: ../../inventory_management.php");
    exit();
}
?>
