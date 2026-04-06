<?php
// Include your database configuration file
require_once '../../../../config/database.php';
// Check if the form data is received via POST request
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Sanitize and collect form data
    $lotGcsId = $_POST['lot_gcs_id'];
    // $bedNo = $_POST['bed'];
    $traySize = $_POST['tray_size_for_display'];
    $trayTaken = $_POST['tray_qty_temp_for_display'];
    $dateSorted = date('Y-m-d'); // Get current date as date sorted
    $lotNo = $_POST['lot_no'];
    $workers = json_decode($_POST['workers'], true);
    $supervisor_gcs_id = $_SESSION['user_id'];
    // Insert into lot_sorting table
    $lotSortingInsertQuery = "INSERT INTO lot_sorting (lot_gcs_id, tray_size, tray_taken, date_sorted, supervisor_gcs_id) VALUES (?, ?, ?, ?, ?)";
    $stmt_lotSortingInsertQuery = $conn->prepare($lotSortingInsertQuery);
    $stmt_lotSortingInsertQuery->bind_param("isisi", $lotGcsId, $traySize, $trayTaken, $dateSorted, $supervisor_gcs_id);
    $resultlotSortingInsert = $stmt_lotSortingInsertQuery->execute();
   
    // Insert into lot_sorting table
    $lotSortingInsertQuery__copy = "INSERT INTO lot_sorting__copy (lot_gcs_id, tray_size, tray_taken, date_sorted, supervisor_gcs_id) VALUES (?, ?, ?, ?, ?)";
    $stmt_lotSortingInsertQuery__copy = $conn->prepare($lotSortingInsertQuery__copy);
    $stmt_lotSortingInsertQuery__copy->bind_param("isisi", $lotGcsId, $traySize, $trayTaken, $dateSorted, $supervisor_gcs_id);
    $resultlotSortingInsert__copy = $stmt_lotSortingInsertQuery__copy->execute();

    if ($resultlotSortingInsert) {

        // Get the last inserted sorting_id
        $lastInsertedId = $stmt_lotSortingInsertQuery->insert_id;

        // // Subtract tray_taken from tray_qty_temp in lot_gcs table
        $isSorting = 1; // Set is_sorting to 1 if quality_a is null
        $unit_value = $_SESSION['unit'];
        $updateIsSortingQuery = "UPDATE lot_gcs__mapping SET is_sorting = ? WHERE lot_gcs_id = ? AND unit = ?";
        $stmtUpdateIsSorting = $conn->prepare($updateIsSortingQuery);
        $stmtUpdateIsSorting->bind_param("iis", $isSorting, $lotGcsId, $unit_value);
        $stmtUpdateIsSorting->execute();
        $stmtUpdateIsSorting->close();

        // // Subtract tray_taken from qty_temp in lot_gcs__beds table
        // $updateBedQtyTempQuery = "UPDATE lot_gcs__beds SET status = 1, temp_qty = temp_qty - ?, sorting_id = ? WHERE lot_gcs_id = ?";
        // $stmt_updateBedQtyTemp = $conn->prepare($updateBedQtyTempQuery);
        // $stmt_updateBedQtyTemp->bind_param("iii", $trayTaken, $lastInsertedId, $lotGcsId);
        // $stmt_updateBedQtyTemp->execute();
        // $stmt_updateBedQtyTemp->close();


        // Insert into lot_gcs_worker table for each worker name
        
          

        $phase = 'Sorting'; // Set phase as sorting for lot_gcs_worker table
                // Insert workers into lot_gcs__workers table
                $lotGcsWorkersInsertQuery = "INSERT INTO lot_gcs__worker (lot_no, lot_gcs_id, worker_name, working_hours, phase, sorting_id) VALUES (?, ?, ?, ?, ?, ?)";
                $stmt_lotGcsWorkersInsert = $conn->prepare($lotGcsWorkersInsertQuery);
                $stmt_lotGcsWorkersInsert->bind_param("sisssi", $lotNo, $lotGcsId, $workerName, $workingHours, $phase, $lastInsertedId);
        
                // Iterate over workers and insert each into the database
                foreach ($workers as $worker) {
                    $workerName = $worker['name'];
                    $workingHours = $worker['hours'];
                    $stmt_lotGcsWorkersInsert->execute();
                }
        


        // Check if both inserts were successful
        if ($stmt_lotSortingInsertQuery && $stmt_lotGcsWorkersInsert) {
            // Send success response
            echo json_encode(array('success' => true));
            exit;
        } else {
            // Send error response
            echo json_encode(array('success' => false, 'message' => 'Error occurred while saving sorting data.'));
            exit;
        }
    }
    $stmt_lotSortingInsertQuery->close();
    $stmt_lotGcsWorkersInsert->close();
} else {
    // If the form data is not received, send an error response
    echo json_encode(array('success' => false, 'message' => 'Form data not received.'));
    exit;
}
