<?php
require '../../../config/database.php'; // Include your database connection here

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $lot_sg_id = $_POST['lot_sg_id'];
    $lot_no = $_POST['lot_no'];
    $seed_id = $_POST['seed_id'];
    $seed_variety_id = $_POST['seed_variety_id'];
    $packets_size = $_POST['packets_size'];
    $packets_qty = $_POST['packets_qty'];
    $tray_size = $_POST['tray_size'];
    $TreyQty = $_POST['tray_qty'];
    $SowingDate = $_POST['sowing_date'];
    $ProducationQty = $_POST['total_production'];
    $delivery_date = $_POST['delivery_date'];
    $lot_status = $_POST['lot_status'];

    // Perform database update query
    $sql = "UPDATE lot_sg SET 
            lot_no = '$lot_no',
            seed_id = '$seed_id',
            seed_variety_id = '$seed_variety_id',
            packets_size = '$packets_size',
            packets_qty = '$packets_qty',
            tray_size = '$tray_size',
            tray_qty = '$TreyQty',
            sowing_date = '$SowingDate',
            total_production = '$ProducationQty',
            delivery_date = '$delivery_date',
            lot_status = '$lot_status'
            WHERE lot_sg_id = '$lot_sg_id'";

    // Run the query
    if (mysqli_query($conn, $sql)) {
        // Query executed successfully
        header("Location: ../../incart.php"); // Redirect to success page
        exit();
    } else {
        // Query failed
        echo "Error updating record: " . mysqli_error($conn);
        // You can choose to redirect to an error page or handle the error in any other way
    }
} else {
    // Form not submitted
    header("Location: ../../incart.php"); // Redirect back to the form page
    exit();
}
?>
