<?php
require '../../../config/database.php'; // Include your database connection here

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $request_id = $_POST['request_id'];
    $lot_no = $_POST['lot_no'];
    $request_for = "Return";
    $request_status = "Return Pending";
    $item_returned = !empty($_POST['item_returned']) ? $_POST['item_returned'] : 0;
    $tray_returned = !empty($_POST['tray_returned']) ? $_POST['tray_returned'] : 0;
    $return_status = isset($_POST['return_status']) ? $_POST['return_status'] : 0;

    // Fetch quantity_requested and tray_quantity_requested from request table
    $fetch_query = "SELECT quantity_requested, tray_quantity_requested FROM request WHERE request_id = '$request_id'";
    $result = mysqli_query($conn, $fetch_query);
    $row = mysqli_fetch_assoc($result);

    // Validate $item_returned and $tray_returned
    if ($item_returned > $row['quantity_requested']) {
        echo "Error: Item returned cannot be greater than quantity requested.";
        exit();
    }
    if ($tray_returned > $row['tray_quantity_requested']) {
        echo "Error: Tray quantity returned cannot be greater than tray quantity.";
        exit();
    }

    // Update values based on return_status
    if ($return_status == 1) {
        $request_for = "Demand";
        $request_status = "Demand Approved";
        $item_returned = 0;
        $tray_returned = 0;

    }

    // Perform database update query
    $sql = "UPDATE request SET 
            request_for = '$request_for',
            quantity_requested = '{$row['quantity_requested']}',
            item_used = '{$row['quantity_requested']}' - '$item_returned',
            item_returned = '$item_returned',
            tray_quantity_requested = '{$row['tray_quantity_requested']}',
            tray_returned = '$tray_returned',
            request_status = '$request_status',
            return_status = '$return_status',
            created_at = NOW()
            
            WHERE request_id = '$request_id' AND lot_no = '$lot_no'";

    // Run the query
    if (mysqli_query($conn, $sql)) {
        // Query executed successfully
        header("Location: ../../request.php"); // Redirect to success page
        exit();
    } else {
        // Query failed
        echo "Error updating record: " . mysqli_error($conn);
        // You can choose to redirect to an error page or handle the error in any other way
    }
} else {
    $request_id = $_POST['request_id'];
    // Form not submitted
    header("Location: ../../edit_request.php?id=$request_id"); // Redirect back to the form page
    exit();
}
?>
