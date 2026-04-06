<?php
include '../../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $requestId = $_POST['request_id'];
    $lotNo = $_POST['lot_no'];
    $unit = $_SESSION['unit'];
    $totalProduction = $_POST['total_production'];
    $itemId = $_POST['item_id'];
    $packetSize = $_POST['packets_size'];
    $packetsQty = $_POST['item_used'];
    $trayItemId = $_POST['tray_item_id'];
    $trayQuantityRequested = $_POST['tray_quantity_requested'] - $_POST['tray_returned'];
    $item_returned = $_POST['item_returned'];
    $tray_returned = $_POST['tray_returned'];
    $sowingDate = $_POST['sowing_date'];
    $deliveryDate = $_POST['delivery_date'];
    $lotStatus = "Sowing";

    // Prepare and bind parameters for the INSERT query
    $stmt = $conn->prepare("INSERT INTO lot_sg (lot_no, unit, total_production, item_id, packets_size, packets_qty, tray_item_id, tray_quantity_requested, sowing_date, delivery_date, lot_status) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssisiisisss", $lotNo, $unit, $totalProduction, $itemId, $packetSize, $packetsQty, $trayItemId, $trayQuantityRequested, $sowingDate, $deliveryDate, $lotStatus);

    // Execute the prepared statement
    if ($stmt->execute()) {
        // If insertion is successful, retrieve the inserted lot_sg_id
        $lot_sg_id = $stmt->insert_id;

        // Update the Request table based on conditions using prepared statements
        if ($item_returned == 0 && $tray_returned == 0) {
            $updateRequestSql = "UPDATE request SET lot_sg_id = ?, item_used = ? WHERE request_id = ?";
            $stmtUpdate = $conn->prepare($updateRequestSql);
            $stmtUpdate->bind_param("iii", $lot_sg_id, $packetsQty, $requestId);

            
        } else {

            $updateRequestSql = "UPDATE request SET lot_sg_id = ?, item_used = ?, item_returned = ?, tray_returned = ?, request_for = 'Return', return_status = 1, request_status = 'Return Pending' WHERE request_id = ?";
            $stmtUpdate = $conn->prepare($updateRequestSql);
            $stmtUpdate->bind_param("iiiii", $lot_sg_id, $packetsQty, $item_returned, $tray_returned, $requestId);
            
        }

        // Execute the update prepared statement
        if ($stmtUpdate->execute()) {
            // If update is successful, redirect to a success page or perform any other desired action
            header("Location: ../../supervisor_sg_sowing_germinating.php");
            exit();
        } else {
            // If an error occurs during update, display an error message
            echo "Error updating Request table: " . $stmtUpdate->error;
        }
    } else {
        // If an error occurs during insertion, display an error message
        echo "Error inserting into lot_sg table: " . $stmt->error;
    }

    // Close prepared statements
    $stmt->close();
    $stmtUpdate->close();
}

// Close the database connection
$conn->close();
?>
