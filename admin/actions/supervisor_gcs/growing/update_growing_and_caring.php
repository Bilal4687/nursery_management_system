<?php
require_once '../../../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $date_of_movement_crop = $_POST['date_of_movement_crop'];
    $transfered_to_shed = $_POST['transfered_to_shed'];
    $bed_no = $_POST['bed_no'];
    $tray_size = $_POST['tray_size'];
    $tray_qty = $_POST['tray_qty'];
    $qty_moved_on_bed = $_POST['qty_moved_on_bed'];
    $lot_gcs_id = $_POST['lot_gcs_id']; // Assuming you have this value from the form

    // Prepare the update query for lot_gcs table
    $lotGcsUpdateQuery = "UPDATE lot_gcs 
                          SET date_of_movement_crop = ?, 
                              transfered_to_shed = ?,  
                              bed_no = ?,  
                              tray_size = ?,  
                              tray_qty = ?,  
                              qty_moved_on_bed = ? 
                          WHERE lot_gcs_id = ?";

    $lotGcsStatement = $conn->prepare($lotGcsUpdateQuery);
    $lotGcsStatement->bind_param("ssssssi", $date_of_movement_crop, $transfered_to_shed, $bed_no, $tray_size, $tray_qty, $qty_moved_on_bed, $lot_gcs_id);

    // Execute the update query for lot_gcs table
    $lotGcsResult = $lotGcsStatement->execute();

    if ($lotGcsResult) {
        echo json_encode(array("status" => "success", "message" => "Worker added successfully."));
    } else {
        echo json_encode(array("status" => "success", "message" => "Worker added successfully."));
    }

    // Close the prepared statement
    $lotGcsStatement->close();
}

// Close the database connection
$conn->close();
