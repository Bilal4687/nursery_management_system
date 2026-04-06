<?php


if (isset($_POST['item_id'])) {
    require_once '../../../config/database.php';

    $item_id = $_POST['item_id'];

    // Delete item from items_master table
    $sql_delete = "DELETE FROM items_master WHERE item_id = $item_id";

    if (mysqli_query($conn, $sql_delete)) {
        $_SESSION['status'] = "Item deleted successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Error deleting item: " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    $_SESSION['status'] = "Item ID not provided!";
    $_SESSION['status_code'] = "error";
}

// Redirect back to the page where the user came from
header("Location: ../../inventory_management.php");
exit();
