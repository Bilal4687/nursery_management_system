<?php
include('../../../../config/database.php'); // Adjust based on your project

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lot_gcs_id = $_POST['lot_gcs_id'];
    $dateSorted = $_POST['dateSorted'];
    $disposalNote = $_POST['disposalNote'];
    $expiredTrayQty = intval($_POST['expiredTrayQty']); // Ensure it's an integer

    // Start transaction
    mysqli_begin_transaction($conn);

    try {
        // Fetch sorting_id and current quality_a
        $query = "SELECT sorting_id, quality_a FROM lot_sorting 
                  WHERE lot_gcs_id = '$lot_gcs_id' AND date_sorted = '$dateSorted' AND quality_a > 0";
        $result = mysqli_query($conn, $query);

        if (!$result || mysqli_num_rows($result) == 0) {
            echo "Error: Lot not found!";
            exit;
        }

        $row = mysqli_fetch_assoc($result);
        $sorting_id = $row['sorting_id']; // Get sorting_id
        $currentQualityA = intval($row['quality_a']);
        $newQualityA = max(0, $currentQualityA - $expiredTrayQty); // Prevent negative values

        // Update quality_a in lot_sorting
        $updateQuery = "UPDATE lot_sorting 
                        SET quality_a = '$newQualityA', 
                            disposal_note = '$disposalNote', expired_date = NOW() 
                        WHERE sorting_id = '$sorting_id'";

        if (!mysqli_query($conn, $updateQuery)) {
            throw new Exception("Error updating lot_sorting: " . mysqli_error($conn));
        }

        // Insert expired record into expired_lots table (using sorting_id instead of lot_gcs_id)
        $insertQuery = "INSERT INTO expired_lots (sorting_id, date_sorted, expired_qty, disposal_note, expired_date) 
                        VALUES ('$sorting_id', '$dateSorted', '$expiredTrayQty', '$disposalNote', NOW())";

        if (!mysqli_query($conn, $insertQuery)) {
            throw new Exception("Error inserting into expired_lots: " . mysqli_error($conn));
        }

        // Commit transaction
        mysqli_commit($conn);
        echo "success";
    } catch (Exception $e) {
        // Rollback transaction on error
        mysqli_rollback($conn);
        echo "Error: " . $e->getMessage();
    }

    // Close connection
    mysqli_close($conn);
}
