<?php
// Include your database connection file here
include '../../../config/database.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $requestId = $_POST['request_id'];
    // $order_id = $_POST['order_id'];
    // $target_production = $_POST['target_production'];
    $lotNo = $_POST['lot_no'];
    $totalProduction = $_POST['total_production'];
    $itemId = $_POST['item_id'];
    $packetSize = $_POST['packets_size'];
    $packetsQty = $_POST['item_used'];
    $tray_item_id = $_POST['tray_item_id'];
    $tray_quantity_requested = $_POST['tray_quantity_requested'];
    $sowingDate = $_POST['sowing_date'];
    $deliveryDate = $_POST['delivery_date'];
    // $lotStatus = $_POST['lot_status'];
    $lotStatus = "Sowing";

    // Perform any additional data validation and sanitization if needed

    // Insert into the lot_sg table
    $sql = "INSERT INTO lot_sg ( lot_no, total_production, item_id, packets_size, packets_qty, tray_item_id, tray_quantity_requested, sowing_date, delivery_date, lot_status) 
            VALUES ('$lotNo', '$totalProduction', '$itemId', '$packetSize', '$packetsQty', '$tray_item_id', '$tray_quantity_requested', '$sowingDate', '$deliveryDate', '$lotStatus')";
    
    if (mysqli_query($conn, $sql)) {
        // If insertion is successful, retrieve the inserted lot_sg_id
        $lot_sg_id = mysqli_insert_id($conn);
        
        // Update the Request table with the obtained lot_sg_id
        $updateRequestSql = "UPDATE request SET lot_sg_id = '$lot_sg_id' WHERE request_id = '$requestId'";
        // $updateRequestSql = "UPDATE orders SET order_status = 'Processing - S&G' WHERE order_id = '$order_id'";
        if (mysqli_query($conn, $updateRequestSql)) {
            // If update is successful, redirect to a success page or perform any other desired action
            header("Location: ../../sowing_germinating.php");
            exit();
        } else {
            // If an error occurs during update, display an error message
            echo "Error updating Request table: " . mysqli_error($conn);
        }
    } else {
        // If an error occurs during insertion, display an error message
        echo "Error inserting into lot_sg table: " . mysqli_error($conn);
    }
}

// Close the database connection if needed
mysqli_close($conn);
?>
