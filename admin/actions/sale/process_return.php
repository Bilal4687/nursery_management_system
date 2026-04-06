<?php
// process_return.php
include_once "../../../config/database.php";

// Get the posted data
$order_id = $_POST['order_id'];
$return_qty = $_POST['return_qty'];
$return_reason = $_POST['return_reason'];
$return_date = $_POST['return_date'];

// First, fetch the sorting_ids from the delivery table based on order_id
$query = "SELECT sorting_ids FROM delivery WHERE order_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // Get the first sorting_id from the comma-separated sorting_ids
    $sorting_ids = explode(',', $row['sorting_ids']);
    $sorting_id = $sorting_ids[0]; // We assume the first sorting_id is the one we need

    // Update the lot_sorting table with the return quantity
    $updateQuery = "UPDATE lot_sorting SET quality_a = quality_a + ? WHERE sorting_id = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param("ii", $return_qty, $sorting_id);
    $updateStmt->execute();

    if ($updateStmt->affected_rows > 0) {
        $return_qty_updated = $return_qty * 125;

        // Update the order_items table with the return details
        $updateQueryForReturnQtyRecord = "UPDATE order_items SET return_reason = ?, return_date = ?, return_qty = return_qty + ? , quantity = quantity - ? WHERE order_id = ?";
        $updateStmtForReturnQtyRecord = $conn->prepare($updateQueryForReturnQtyRecord);
        $updateStmtForReturnQtyRecord->bind_param("ssiii", $return_reason, $return_date, $return_qty_updated, $return_qty_updated, $order_id);
        $updateStmtForReturnQtyRecord->execute();

        if ($updateStmtForReturnQtyRecord->affected_rows > 0) {
            // Fetch the total amount, paid amount, and balance from the orders table
            $orderQuery = "SELECT total_amount, advance_payment, balance FROM orders WHERE order_id = ?";
            $orderStmt = $conn->prepare($orderQuery);
            $orderStmt->bind_param("i", $order_id);
            $orderStmt->execute();
            $orderResult = $orderStmt->get_result();

            if ($orderRow = $orderResult->fetch_assoc()) {
                // Calculate the return amount (price * return_qty)
                $total_amount = $orderRow['total_amount'];
                $advance_payment = $orderRow['advance_payment'];
                $balance = $orderRow['balance'];

                // Fetch the prices of items from the order_items table to calculate return amount
                $itemQuery = "SELECT item_id, quantity, Price FROM order_items WHERE order_id = ?";
                $itemStmt = $conn->prepare($itemQuery);
                $itemStmt->bind_param("i", $order_id);
                $itemStmt->execute();
                $itemResult = $itemStmt->get_result();

                // Loop through order items to calculate the total return amount
                $total_return_amount = 0;
                while ($itemRow = $itemResult->fetch_assoc()) {
                    // Calculate return amount per item
                    $return_amount = $itemRow['Price'] * $return_qty * 125;
                    $total_return_amount += $return_amount;
                }

                // Update total amount, balance, and paid amount
                $updated_total_amount = $total_amount - $total_return_amount;
                $updated_balance = $updated_total_amount - $advance_payment;

                // Update the orders table with the new amounts
                $updateOrderQuery = "UPDATE orders SET total_amount = ?, balance = ? WHERE order_id = ?";
                $updateOrderStmt = $conn->prepare($updateOrderQuery);
                $updateOrderStmt->bind_param("dii", $updated_total_amount, $updated_balance, $order_id);
                $updateOrderStmt->execute();

                if ($updateOrderStmt->affected_rows > 0) {
                    echo json_encode(['success' => true]);
                } else {
                    echo json_encode(['success' => false]);
                }
                $updateOrderStmt->close();
            } else {
                echo json_encode(['success' => false, 'message' => 'Order not found']);
            }
            $orderStmt->close();
        } else {
            echo json_encode(['success' => false]);
        }
        $updateStmtForReturnQtyRecord->close();
    } else {
        echo json_encode(['success' => false]);
    }

    $updateStmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Delivery details not found']);
}

$stmt->close();
$conn->close();
?>
