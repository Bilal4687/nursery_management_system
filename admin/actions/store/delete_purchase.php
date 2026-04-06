<?php
require '../../../config/database.php'; // Include your database connection here

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the purchase ID from the POST data
    $purchaseId = mysqli_real_escape_string($conn, $_POST['purchase_id']);

    // Perform deletion
    $sql = "DELETE FROM purchase_history WHERE purchase_id = '$purchaseId'";
    if (mysqli_query($conn, $sql)) {
        echo 'success'; // Return success message
    } else {
        echo 'error'; // Return error message
    }
} else {
    echo 'error'; // Return error message if request method is not POST
}

