<?php
require_once '../../../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Retrieve the form data
    $supervisor_gcs_id = $_SESSION['user_id'];
    $order_id = $_POST['order_id'];
    $lot_sg_id = $_POST['lot_sg_id'];
    $item_id =  $_POST['item_id'];
    $lot_no = $_POST['lot_no'];
    $tray_size = $_POST['tray_size'];
    $tray_qty = $_POST['tray_qty'];
    $tray_qty_temp = $_POST['tray_qty'];
    $sowing_date = $_POST['sowing_date'];
    $date_of_movement_crop = $_POST['date_of_movement_crop'];
    $transfered_to_shed = $_POST['transfered_to_shed'];
    // $lot_status = $_POST['lot_status'];
    $workerNames = json_decode($_POST['workerNames'], true);

    $bedDetails = json_decode($_POST['bedDetails'], true); // Decode the JSON string into an associative array

    // Initialize variable to store total quantity moved on beds
    $qty_moved_on_bed = 0;
    $aggregatedBedQty = [];
    $unitSet = [];
    $unitAggregatedQty = []; // New array to store aggregated quantities for each unit

    // Calculate total quantity moved on beds and aggregate quantities moved for each bed
    foreach ($bedDetails as $bedDetail) {
        $qty_moved_on_bed += $bedDetail['qtyMoved'];
        // Add unit to unitSet
        $unitSet[$bedDetail['unitName']] = true;

        // If the bed is already in the aggregated array, add the quantity moved to its total
        if (isset($aggregatedBedQty[$bedDetail['bedName']])) {
            $aggregatedBedQty[$bedDetail['bedName']]['qtyMoved'] += $bedDetail['qtyMoved'];
        } else {
            // Otherwise, initialize the quantity moved for the bed
            $aggregatedBedQty[$bedDetail['bedName']] = [
                'qtyMoved' => $bedDetail['qtyMoved'],
                'unitName' => $bedDetail['unitName']
            ];
        }

        // Aggregate quantities for each unit
        if (isset($unitAggregatedQty[$bedDetail['unitName']])) {
            $unitAggregatedQty[$bedDetail['unitName']] += $bedDetail['qtyMoved'];
        } else {
            $unitAggregatedQty[$bedDetail['unitName']] = $bedDetail['qtyMoved'];
        }
    }

    // Determine the value for is_combined column
    $is_combined = (count($unitSet) > 1) ? 1 : 0;

    // Create a comma-separated string of unique units
    $lot_stored_in_shed = implode(', ', array_map('strtolower', array_keys($unitSet)));


    // Prepare the insert query for lot_gcs table
    $lotGcsInsertQuery = "INSERT INTO lot_gcs (lot_sg_id, item_id, lot_no, tray_size, tray_qty, tray_qty_temp, sowing_date, date_of_movement_crop, transfered_to_shed, qty_moved_on_bed, supervisor_gcs_id, is_combined, lot_stored_in_shed) 
      VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $lotGcsStatement = $conn->prepare($lotGcsInsertQuery);
    $lotGcsStatement->bind_param("iissssssssiss", $lot_sg_id, $item_id, $lot_no, $tray_size, $tray_qty, $tray_qty_temp, $sowing_date, $date_of_movement_crop, $transfered_to_shed, $qty_moved_on_bed, $supervisor_gcs_id, $is_combined, $lot_stored_in_shed);

    // Execute the insert query for lot_gcs table
    $lotGcsResult = $lotGcsStatement->execute();


    if ($lotGcsResult) {
        // Retrieve the last inserted ID
        $lot_gcs_id = $conn->insert_id;

        $phase = 'Growing & Caring'; // Set phase as sorting for lot_gcs_worker table
        // Insert workers into lot_gcs__workers table
        $lotGcsWorkersInsertQuery = "INSERT INTO lot_gcs__worker (lot_no, lot_gcs_id, worker_name, working_hours, phase) VALUES (?, ?, ?, ?, ?)";
        $lotGcsWorkerStatement = $conn->prepare($lotGcsWorkersInsertQuery);
        $lotGcsWorkerStatement->bind_param("sisss", $lot_no, $lot_gcs_id, $workerName, $workingHours, $phase);

        // Initialize variables for worker name and hours
        $workerName = "";
        $workingHours = "";
        foreach ($workerNames as $worker) {
            // Check if the keys 'name' and 'hours' exist in the worker array
            if (isset($worker['name']) && isset($worker['hours'])) {
                // Assign the values to the variables
                $workerName = $worker['name'];
                $workingHours = $worker['hours'];

                // Insert the worker name and hours into the database
                $lotGcsWorkerStatement->execute();
            } else {
                // Handle the case where the keys are missing
                echo "Error: Worker name or hours are missing.";
            }
        }

        // Prepare the insert query for lot_gcs__beds table
        $lotGcsBedsInsertQuery = "INSERT INTO lot_gcs__beds (lot_gcs_id, bed_no, qty, temp_qty, unit) 
                                   VALUES (?, ?, ?, ?, ?)";

        $lotGcsBedsStatement = $conn->prepare($lotGcsBedsInsertQuery);

        // Execute the insert query for lot_gcs__beds table for each bed detail
        foreach ($aggregatedBedQty as $bedName => $bedDetail) {
            $unitName = strtolower($bedDetail['unitName']);
            $lotGcsBedsStatement->bind_param("issis", $lot_gcs_id, $bedName, $bedDetail['qtyMoved'], $bedDetail['qtyMoved'], $unitName);
            $lotGcsBedsStatement->execute();
        }
        // Prepare the insert query for lot_gcs__mapping table
        $lotGcsMappingInsertQuery = "INSERT INTO lot_gcs__mapping (lot_gcs_id, unit, qty, temp_qty, lot_gcs_mapping_status, created_at, updated_at) 
          VALUES (?, ?, ?, ?, 'Growing In Progress', NOW(), NOW())";

        $lotGcsMappingStatement = $conn->prepare($lotGcsMappingInsertQuery);

        // Execute the insert query for lot_gcs__mapping table for each unit
        foreach ($unitAggregatedQty as $unitName => $qty) {
            $unitName = strtolower($unitName);
            $lotGcsMappingStatement->bind_param("isis", $lot_gcs_id, $unitName, $qty, $qty);
            $lotGcsMappingStatement->execute();
        }
        echo "success";
    } else {
        echo "Error: " . $conn->error;
    }

    // Close the prepared statements
    $lotGcsStatement->close();
    $lotGcsWorkerStatement->close();
    $lotGcsBedsStatement->close();
}

// Close the database connection
$conn->close();
