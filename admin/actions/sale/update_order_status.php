<?php
include '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $order_id = $_POST['order_id'];
    $order_status = $_POST['order_status'];
    $cancel_reason = $_POST['cancel_reason'] ?? null;

    if (!empty($order_id) && !empty($order_status)) {
        // Update query
        $sql = "UPDATE orders SET order_status = ?, cancel_reason = ? WHERE order_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssi", $order_status, $cancel_reason, $order_id);

        if ($stmt->execute()) {
                // Check if the order is canceled
                if ($order_status === 'Cancelled') {
                    // Step 2: Get the buffer_order_id from the canceled order
                    $sql = "SELECT buffer_order_id FROM orders WHERE order_id = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $order_id);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $buffer_order = $result->fetch_assoc();
    
                    $buffer_order_id = $buffer_order['buffer_order_id'];
    
                    if ($buffer_order_id) {
                        // Step 3: Get the order items from the canceled order
                        $sql = "SELECT item_id, quantity FROM order_items WHERE order_id = ?";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("i", $order_id);
                        $stmt->execute();
                        $result = $stmt->get_result();
    
                        // Step 4: Update the buffer order's items with the canceled quantities
                        while ($order_item = $result->fetch_assoc()) {
                            $item_id = $order_item['item_id'];
                            $quantity = $order_item['quantity'];
    
                            // Step 5: Fetch the current quantity of the item in the buffer order
                            $select_sql = "SELECT quantity FROM order_items WHERE order_id = ? AND item_id = ?";
                            $select_stmt = $conn->prepare($select_sql);
                            $select_stmt->bind_param("ii", $buffer_order_id, $item_id);
                            $select_stmt->execute();
                            $select_result = $select_stmt->get_result();
                            $buffer_item = $select_result->fetch_assoc();
    
                            if ($buffer_item) {
                                $current_buffer_quantity = $buffer_item['quantity'];
                                // Step 6: Update the buffer order's quantity by adding the canceled order's quantity
                                $new_buffer_quantity = $current_buffer_quantity + $quantity;
    
                                // Update the buffer order's quantity in the database
                                $update_sql = "UPDATE order_items SET quantity = ? WHERE order_id = ? AND item_id = ?";
                                $update_stmt = $conn->prepare($update_sql);
                                $update_stmt->bind_param("iii", $new_buffer_quantity, $buffer_order_id, $item_id);
    
                                if (!$update_stmt->execute()) {
                                    throw new Exception("Error updating buffer order quantity: " . $conn->error);
                                }
                            }
                        }
                    }
                }
            echo "Order status updated successfully.";
        } else {
            echo "Error updating record: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Invalid input.";
    }
}

$conn->close();

?>
