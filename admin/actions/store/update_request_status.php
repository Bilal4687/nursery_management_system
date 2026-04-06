<?php
require '../../../config/database.php'; // Include your database connection here

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $request_id = $_POST['id'];
    $new_status = $_POST['value'];
    $itemData = isset($_POST['itemData']) ? $_POST['itemData'] : [];

    // Get the request details from the database
    $sql = "SELECT * FROM request WHERE request_id = '$request_id'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Check if the request is for "Demand" or "Return"
        if ($new_status == "Demand Approved" || $new_status == "Return Approved") {
            // Retrieve tray and coco quantities from the request details
            $tray_quantity_requested = $row['tray_quantity_requested'];
            $tray_item_id = $row['tray_item_id'];
            $coco_quantity_requested = $row['coco_quantity_requested'];
            $coco_item_id = $row['coco_item_id'];

            // Update stock quantities for items
            foreach ($itemData as $item) {
                $item_id = $item['item_id'];
                $lot_no = $item['lot_no'];
                $take_qty = $item['take_qty'];

                // Update stock quantity for items
                $sql_update_item = "UPDATE items_master SET quantity_in_stock = quantity_in_stock " . ($new_status == "Demand Approved" ? "- $take_qty" : "+ $take_qty") . " WHERE item_id = $item_id";
                $conn->query($sql_update_item);

                // Insert lot packet history
                $sql_insert_history = "INSERT INTO request__lot_packet_history (request_id, lot_no, packets_given, created_at) 
                  VALUES ('$request_id', '$lot_no', '$take_qty', NOW())";
                $conn->query($sql_insert_history);
            }



            // Update tray quantity if tray_item_id is provided
            if ($tray_item_id) {
                $sql_update_tray = "UPDATE items_master SET quantity_in_stock = quantity_in_stock " . ($new_status == "Demand Approved" ? "- $tray_quantity_requested" : "+ $tray_quantity_requested") . " WHERE item_id = $tray_item_id";
                $conn->query($sql_update_tray);
            }

            // Update coco quantity if coco_item_id is provided
            if ($coco_item_id) {
                $sql_update_coco = "UPDATE items_master SET quantity_in_stock = quantity_in_stock " . ($new_status == "Demand Approved" ? "- $coco_quantity_requested" : "+ $coco_quantity_requested") . " WHERE item_id = $coco_item_id";
                $conn->query($sql_update_coco);
            }

            // Prepare and execute the update query for the request table
            $item_ids_str = implode(',', array_column($itemData, 'item_id'));
            $lot_nos_str = implode(',', array_column($itemData, 'lot_no'));

            $sql = "UPDATE request SET 
                        request_status = '$new_status', 
                        lot_no = '$lot_nos_str' 
                    WHERE request_id = $request_id";

        } elseif ($new_status == "Rejected") {

            // Update the request status and store the rejection remark
            $remark = isset($_POST['remarks']) ? $_POST['remarks'] : '';
            $sql = "UPDATE request SET 
                        request_status = '$new_status', 
                        remark = '$remark' 
                    WHERE request_id = $request_id";
                    
        } else {
            // If the status is not "Demand Approved", "Return Approved", or "Rejected", just update the status
            $sql = "UPDATE request SET request_status = '$new_status' WHERE request_id = $request_id";
        }

        // Execute the update query
        if ($conn->query($sql) === TRUE) {
            echo json_encode(array("success" => true));
        } else {
            echo json_encode(array("success" => false, "message" => $conn->error));
        }
    } else {
        echo json_encode(array("success" => false, "message" => "Request not found."));
    }

    // Close the database connection
    $conn->close();
}
