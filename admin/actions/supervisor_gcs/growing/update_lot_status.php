<?php
require_once '../../../../config/database.php';

if (isset($_POST['lot_gcs_id'], $_POST['new_status'])) {
    $lotId = $_POST['lot_gcs_id'];
    $newStatus = $_POST['new_status'];
    $unit = $_SESSION['unit'];
    // Get the current timestamp
    $currentTimestamp = date("Y-m-d H:i:s");

    // Prepare the SQL statement to update lot_gcs__mapping
    $sql = "UPDATE lot_gcs__mapping SET lot_gcs_mapping_status = ?, updated_at = ? WHERE lot_gcs_id = ? AND unit = ?";
    
    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssis", $newStatus, $currentTimestamp, $lotId, $unit);
    
    // Execute the statement
    if ($stmt->execute()) {
        // Check if all records for the given lot_gcs_id have the status 'Growing Done'
        $checkSql = "SELECT COUNT(*) as total, SUM(CASE WHEN lot_gcs_mapping_status = 'Growing Done' THEN 1 ELSE 0 END) as done FROM lot_gcs__mapping WHERE lot_gcs_id = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("i", $lotId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();
        $row = $checkResult->fetch_assoc();
        
        // If all records have the status 'Growing Done', update the lot_status in lot_gcs table
        if ($row['total'] == $row['done']) {
            $updateLotSql = "UPDATE lot_gcs SET lot_status = 'Growing Done' WHERE lot_gcs_id = ?";
            $updateLotStmt = $conn->prepare($updateLotSql);
            $updateLotStmt->bind_param("i", $lotId);
            $updateLotStmt->execute();
            $updateLotStmt->close();
        }

        $checkStmt->close();
        echo "Status updated successfully.";
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
} else {
    echo "Lot ID and new status not provided.";
}
?>
