<?php
include '../../../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $requestId = $_POST['request_id'];
    // Assuming lot_no is submitted as an array
    // $lotNosArray = $_POST['lot_no']; // This is an array of lot numbers
  
    
    // $lotNo = implode(',', $lotNosArray); // Convert array to a string separated by commas
    $lotNosInput = $_POST['lot_no'] ?? [];

if (is_array($lotNosInput)) {
    $lotNo = implode(',', $lotNosInput);
} else {
    $lotNo = $lotNosInput;
}


    $unit = $_SESSION['unit'] ?? null;
    $totalProduction = $_POST['total_production'];
    $itemId = $_POST['item_id'];
    $packetSize = $_POST['packets_size'];
    $packetsQty = $_POST['item_used'];
    $trayItemId = $_POST['tray_item_id'];
    $trayQuantityRequested = $_POST['tray_quantity_requested'] - $_POST['tray_returned'];
    $itemReturned = $_POST['item_returned'];
    $trayReturned = $_POST['tray_returned'];
    $sowingDate = $_POST['sowing_date'];
    $deliveryDate = $_POST['deliveryDate'];
    $lotStatus = "Sowing";
    $order_ids = $_POST['order_ids'];
    $buffer_order_id = $_POST['buffer_order_id'];

    // Fetch the item_name from item_masters table using item_id
    $stmtFetch = $conn->prepare("SELECT item_name FROM items_master WHERE item_id = ?");
    $stmtFetch->bind_param("i", $itemId);
    $stmtFetch->execute();
    $stmtFetch->bind_result($itemName);
    $stmtFetch->fetch();
    $stmtFetch->close();

    // Prepare and bind parameters for the INSERT query
    $stmt = $conn->prepare("INSERT INTO lot_sg (lot_no, unit, total_production, item_id, item_name, packets_size, packets_qty, tray_item_id, tray_quantity_requested, sowing_date, delivery_date, lot_status,order_ids, buffer_order_id) 
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssissiisisssss", $lotNo, $unit, $totalProduction, $itemId, $itemName, $packetSize, $packetsQty, $trayItemId, $trayQuantityRequested, $sowingDate, $deliveryDate, $lotStatus, $order_ids, $buffer_order_id);

    // Execute the prepared statement
    if ($stmt->execute()) {
        // If insertion is successful, retrieve the inserted lot_sg_id
        $lot_sg_id = $stmt->insert_id;

        // Update the Request table based on conditions using prepared statements
        if ($itemReturned == 0 && $trayReturned == 0) {
            $updateRequestSql = "UPDATE request SET lot_sg_id = ?, item_used = ? WHERE request_id = ?";
            $stmtUpdate = $conn->prepare($updateRequestSql);
            $stmtUpdate->bind_param("iii", $lot_sg_id, $packetsQty, $requestId);
        } else {
            $updateRequestSql = "UPDATE request SET lot_sg_id = ?, item_used = ?, item_returned = ?, tray_returned = ?, request_for = 'Return', return_status = 1, request_status = 'Return Pending' WHERE request_id = ?";
            $stmtUpdate = $conn->prepare($updateRequestSql);
            $stmtUpdate->bind_param("iiiii", $lot_sg_id, $packetsQty, $itemReturned, $trayReturned, $requestId);
        }

        // Execute the update statement
        if ($stmtUpdate->execute()) {

            $updateMapping = "SELECT order_stock_mapping_id from order_stock_mapping WHERE request_id =  $requestId";
            $updateMapping = $conn->prepare("SELECT order_stock_mapping_id from order_stock_mapping WHERE request_id = ?");
            $updateMapping->bind_param("i", $requestId);
            $updateMapping->execute();
            $updateMapping->bind_result($order_stock_mapping_id);
            // Now handle the tray_carat_mapping logic
            if ($updateMapping->fetch()) {
                $updateMapping->close();

                // Now handle the tray_carat_mapping logic
                if (isset($_POST['lot_no'], $_POST['packet_qty'], $_POST['from_lot'], $_POST['to_lot'], $_POST['carat_used'])) {
                    // Arrays for holding the POST values
                    $lotNos = $_POST['lot_no']; // Array of lot numbers
                    $packetQtys = $_POST['packet_qty']; // Array of packet quantities
                    $fromLots = $_POST['from_lot']; // Array of 'from' lot numbers
                    $toLots = $_POST['to_lot']; // Array of 'to' lot numbers
                    $carats_used = $_POST['carat_used']; // Array of 'to' lot numbers

                    // Assuming the user has submitted these arrays and they all have the same length
                    for ($i = 0; $i < count($lotNos); $i++) {
                        // Get each corresponding row value
                        $lotNo = $lotNos[$i];
                        $packetQty = $packetQtys[$i];
                        $fromLot = $fromLots[$i];
                        $toLot = $toLots[$i];
                        $carat_used = $carats_used[$i];

                        // Prepare your SQL insert query for tray_carat_mapping
                        $sql = "INSERT INTO tray_carat_mapping (request_id, lot_sg_id, lot_no, tray_id, packet_qty, from_carat, to_carat, carat_used) 
                                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

                        if ($stmt = $conn->prepare($sql)) {
                            $stmt->bind_param("iisissss", $requestId, $lot_sg_id, $lotNo, $trayItemId, $packetQty, $fromLot, $toLot, $carat_used);

                            // Execute the query
                            if ($stmt->execute()) {
                                echo "Lot No: $lotNo saved successfully.<br>";

                                // Now, update the lot_sg_id in the order_stock_mapping table
                                $updateLotSgId = $conn->prepare("UPDATE order_stock_mapping SET lot_sg_id = ? WHERE request_id = ?");
                                $updateLotSgId->bind_param("ii", $lot_sg_id, $requestId);

                                if ($updateLotSgId->execute()) {
                                    echo "Updated lot_sg_id in order_stock_mapping for request_id: $requestId.<br>";
                                } else {
                                    echo "Error updating lot_sg_id: " . $updateLotSgId->error . "<br>";
                                }
                                $updateLotSgId->close();
                            } else {
                                echo "Error saving Lot No: $lotNo - " . $stmt->error . "<br>";
                            }

                            // Close the statement for tray_carat_mapping insert
                            $stmt->close();
                        } else {
                            echo "Error preparing statement: " . $conn->error . "<br>";
                        }
                    }
                } else {
                    echo "Invalid request. Lot No, Packet Qty, From Lot, and To Lot are required.";
                }


                header("Location: ../../../supervisor_sg_sowing_germinating.php");
                exit();
            } else {
                echo "No order_stock_mapping record found for request_id: $requestId.";
            }
        } else {
            echo "Error updating record: " . $stmtUpdate->error;
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the prepared statements
    $stmt->close();
    $stmtUpdate->close();
    $conn->close();
}
