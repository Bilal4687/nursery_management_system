<?php
// Include your database connection file here
include '../../../../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST['supervisor_user_id'])) {
        // Retrieve data from the form
        $request_for = "Demand";
        $lot_no = null;
        $seed_variety_id = $_POST['seed_variety_id'];
        $packets_qty = $_POST['packets_qty'];
        $tray_item_id = $_POST['tray_item_id'];
        $tray_quantity_requested = $_POST['tray_quantity_requested'];
        $coco_item_id = $_POST['coco_item_id'];
        $coco_quantity_requested = $_POST['coco_quantity_requested'];
        $request_status = "Demand Pending";
        $supervisor_user_id = $_POST['supervisor_user_id'];
        $supervisor_unit = $_SESSION['unit'];
        $bufferQty = $_POST['BufferQtyToStore'];
        $price = $_POST['price'];
        $orderIdsToUpdate = $_POST['order_ids'];
        $delivery_date = $_POST['deliveryDate'];
        $finalBufferOrderId = null;  // This will store the final buffer order ID
        $item_name_for_buffer_order = $_POST['item_name_for_buffer_order'];
        $item_id = $_POST['item_id'];

        // Check if production quantity is greater than order quantity
        if ($bufferQty > 0) {
            // Check if a Buffer Order already exists for the same item, delivery_date, and status not 'Cancelled'
            $checkBufferOrderQuery = "SELECT o.order_id, oi.quantity 
                                      FROM orders o 
                                      JOIN order_items oi ON o.order_id = oi.order_id 
                                      WHERE o.customer_name = 'Buffer Order' 
                                      AND oi.item_name = ? 
                                      AND o.delivery_date = ? 
                                      AND o.order_status != 'Cancelled'";

            $stmtCheck = $conn->prepare($checkBufferOrderQuery);
            $stmtCheck->bind_param("ss", $item_name_for_buffer_order, $delivery_date);
            $stmtCheck->execute();
            $stmtCheck->store_result();

            // If a buffer order exists, update the quantity
            if ($stmtCheck->num_rows > 0) {
                $stmtCheck->bind_result($existingBufferOrderId, $existingBufferQty);
                $stmtCheck->fetch();
             
                // Update the quantity for the existing buffer order
                $newBufferQty = $existingBufferQty + $bufferQty;
                $updateBufferQtyQuery = "UPDATE order_items 
                                         SET quantity = ? 
                                         WHERE order_id = ? AND item_name = ?";
                $stmtUpdate = $conn->prepare($updateBufferQtyQuery);
                $stmtUpdate->bind_param("iis", $newBufferQty, $existingBufferOrderId, $item_name_for_buffer_order);

                if ($stmtUpdate->execute()) {
                    echo "Buffer order quantity updated successfully.";
                    $finalBufferOrderId = $existingBufferOrderId;
                } else {
                    echo "Error updating buffer order quantity: " . $stmtUpdate->error;
                }

            } else {
                // If no buffer order exists, create a new one
                $customer_name = 'Buffer Order';
                $customer_mobile = '7066262606';
                $customer_address = 'Mundwadi Kannad Sambhajinagar';
                $order_date = $_POST['orderDate'];
                $sowing_date = $_POST['sowingDate'];
                $delivery_mode = 'Without Delivery';
                $created_date = $_POST['createdDate'];
                $order_status = 'Processing-S&G';
                $flag = 1;

                // Insert a new buffer order into the orders table
                $insertOrderQuery = "INSERT INTO orders (customer_name, customer_mobile, customer_address, order_date, sowing_date, delivery_date, delivery_mode, created_date, order_status, flag) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                $stmtInsertOrder = $conn->prepare($insertOrderQuery);
                $stmtInsertOrder->bind_param(
                    "sssssssssi", 
                    $customer_name, 
                    $customer_mobile, 
                    $customer_address, 
                    $order_date, 
                    $sowing_date, 
                    $delivery_date, 
                    $delivery_mode, 
                    $created_date, 
                    $order_status, 
                    $flag
                );

                if ($stmtInsertOrder->execute()) {
                    $newOrderId = $stmtInsertOrder->insert_id;
                    $finalBufferOrderId = $newOrderId;

                    // Insert the item details into the order_items table
                    $insertItemQuery = "INSERT INTO order_items (item_name, order_id, item_id, quantity, Price) 
                                        VALUES (?, ?, ?, ?, ?)";
                    $stmtInsertItem = $conn->prepare($insertItemQuery);
                    $stmtInsertItem->bind_param("siidd", $item_name_for_buffer_order, $newOrderId, $item_id, $bufferQty, $price);

                    if ($stmtInsertItem->execute()) {
                        echo "New buffer order created successfully with ID: $newOrderId";
                    } else {
                        echo "Error inserting item into order_items: " . $stmtInsertItem->error;
                    }
                } else {
                    echo "Error creating new buffer order: " . $stmtInsertOrder->error;
                }
            }

            // Close the buffer order check statement
            $stmtCheck->close();
        }

        // Update the order flags for the existing order IDs if needed
        if (!empty($orderIdsToUpdate)) {
            if (is_string($orderIdsToUpdate)) {
                $orderIdsToUpdate = explode(',', $orderIdsToUpdate);
            }
            $orderIds = implode(',', array_map('intval', $orderIdsToUpdate));

            $updateFlagSql = "UPDATE orders SET order_status = 'Processing-S&G', flag = 1 WHERE order_id IN ($orderIds)";
            if (mysqli_query($conn, $updateFlagSql)) {
                echo "Order flags updated successfully.";
            } else {
                echo "Error updating order flags: " . mysqli_error($conn);
            }
        }

        // Insert the new request in the request table, including order_ids and buffer_order_id
        $sql = "INSERT INTO request (request_for, lot_no, shed, item_id, quantity_requested, tray_item_id, tray_quantity_requested, coco_item_id, coco_quantity_requested, request_status, supervisor_user_id, delivery_date, order_ids, buffer_order_id) 
                VALUES ('$request_for', '$lot_no', '$supervisor_unit', '$seed_variety_id', '$packets_qty', '$tray_item_id', '$tray_quantity_requested', '$coco_item_id', '$coco_quantity_requested', '$request_status', '$supervisor_user_id', '$delivery_date', '$orderIds', '$finalBufferOrderId')";

        if (mysqli_query($conn, $sql)) {
            echo "Request saved successfully.";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);

        // Redirect to the request page after saving
        header("Location: ../../../request.php");
        exit();
    } else {
        echo "Some required fields are missing.";
    }
} else {
    echo "Form not submitted.";
}
