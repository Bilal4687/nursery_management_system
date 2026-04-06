<?php
require_once('../../../../config/database.php');

if (isset($_POST['sorting_id']) && !empty($_POST['sorting_id'])) {

    // Get the data from the AJAX request
    $sortingId = $_POST['sorting_id'];
    $qualityA = $_POST['quality_a'];
    $qualityB = $_POST['quality_b'];
    $wastage = $_POST['wastage'];

    

    // Check if quality_a is null for the specified sorting_id
    $sql = "SELECT lot_gcs_id, quality_a FROM lot_sorting WHERE sorting_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $sortingId);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $lot_gcs_id = $row['lot_gcs_id'];
        $unit_value = $_SESSION['unit'];
        $qualityAValue = $row['quality_a'];

        // Update the lot_sorting table
        $stmtUpdateSortingTable = $conn->prepare("UPDATE lot_sorting SET quality_a = ?, quality_b = ?, wastage = ? WHERE sorting_id = ?");
        $stmtUpdateSortingTable->bind_param("iiii", $qualityA, $qualityB, $wastage, $sortingId);
        // Update the lot_sorting__copy table
        $stmtUpdateSortingTable__copy = $conn->prepare("UPDATE lot_sorting__copy SET quality_a = ?, quality_b = ?, wastage = ? WHERE sorting_id = ?");
        $stmtUpdateSortingTable__copy->bind_param("iiii", $qualityA, $qualityB, $wastage, $sortingId);

        if ($stmtUpdateSortingTable->execute() && $stmtUpdateSortingTable__copy->execute()) {
            // Update tray_qty_temp in lot_gcs__mapping table
            $stmtUpdateTempTrayQty = $conn->prepare("UPDATE lot_gcs__mapping SET temp_qty = ? WHERE lot_gcs_id = ? AND unit = ?");
            $stmtUpdateTempTrayQty->bind_param("iis", $qualityB, $lot_gcs_id, $unit_value);
            $stmtUpdateTempTrayQty->execute();
            $stmtUpdateTempTrayQty->close();

            // Check if quality_a is being set to a non-null value
            if ($qualityAValue === null && $qualityA !== null) {
                // Set is_sorting to 0
                $stmtUpdateIsSorting = $conn->prepare("UPDATE lot_gcs__mapping SET is_sorting = 0 WHERE lot_gcs_id = ? AND unit = ?");
                $stmtUpdateIsSorting->bind_param("is", $lot_gcs_id, $unit_value);
                $stmtUpdateIsSorting->execute();
                $stmtUpdateIsSorting->close();
            } elseif ($qualityAValue === null) {
                // Set is_sorting to 1
                $stmtUpdateIsSorting = $conn->prepare("UPDATE lot_gcs__mapping SET is_sorting = 1 WHERE lot_gcs_id = ? AND unit = ?");
                $stmtUpdateIsSorting->bind_param("is", $lot_gcs_id, $unit_value);
                $stmtUpdateIsSorting->execute();
                $stmtUpdateIsSorting->close();
            }

            $response = array('success' => true, 'message' => 'Sorting quality updated successfully');
        } else {
            $response = array('success' => false, 'message' => 'Error updating sorting quality: ' . $conn->error);
        }
        $stmtUpdateSortingTable->close();
        $conn->close();

        // Return response as JSON
        echo json_encode($response);
    } else {
        $response = array('success' => false, 'message' => 'Error executing query: ' . $conn->error);
        echo json_encode($response);
    }
} else {
    echo 'No Id Provided';
}
?>
