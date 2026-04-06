<?php
include_once "../../config/database.php";

header('Content-Type: application/json');

// Collect POST data
$order_id       = $_POST['order_id']       ?? 0;
$return_reason  = $_POST['return_reason']  ?? '';
$return_date    = $_POST['return_date']    ?? date('Y-m-d');

// Per-lot return inputs
$sorting_ids        = $_POST['sorting_ids']      ?? [];
$lot_nos            = $_POST['lot_nos']          ?? [];
$lot_return_qtys    = $_POST['lot_return_qty']   ?? [];

if (!$order_id || empty($sorting_ids)) {
    echo json_encode(['success' => false, 'message' => 'Missing order ID or lot data.']);
    exit;
}

$conn->begin_transaction();

try {
    $total_return_trays = 0;
    $total_return_amount = 0;

    // Fetch price info from order_items (assumes 1 item per order)
    $priceQuery = "SELECT Price FROM order_items WHERE order_id = ? LIMIT 1";
    $priceStmt = $conn->prepare($priceQuery);
    $priceStmt->bind_param("i", $order_id);
    $priceStmt->execute();
    $priceResult = $priceStmt->get_result();
    $priceRow = $priceResult->fetch_assoc();
    $item_price = $priceRow['Price'] ?? 0;
    $priceStmt->close();

    // Loop through each lot for returns
    foreach ($sorting_ids as $key => $sorting_id) {
        $lot_no = $lot_nos[$key] ?? '';
        $lot_return_qty = intval($lot_return_qtys[$key] ?? 0);

        if ($lot_return_qty <= 0) continue;

        // 🧮 Update the lot_sorting table
        $updateLotSql = "UPDATE lot_sorting SET quality_a = quality_a + ? WHERE sorting_id = ?";
        $updateLotStmt = $conn->prepare($updateLotSql);
        $updateLotStmt->bind_param("ii", $lot_return_qty, $sorting_id);
        $updateLotStmt->execute();
        $updateLotStmt->close();

        // 🧾 Log in lot_returns
        $logSql = "INSERT INTO orders__returns (order_id, sorting_id, lot_no, return_qty, return_reason, return_date)
                   VALUES (?, ?, ?, ?, ?, ?)";
        $logStmt = $conn->prepare($logSql);
        $logStmt->bind_param("iissss", $order_id, $sorting_id, $lot_no, $lot_return_qty, $return_reason, $return_date);
        $logStmt->execute();
        $logStmt->close();

        $total_return_trays += $lot_return_qty;
        $total_return_amount += ($item_price * $lot_return_qty * 125); // 125 seeds per tray
    }

    // 🧮 Update order_items (adjust returned trays & total quantity)
    if ($total_return_trays > 0) {
        $return_trays_in_seeds = $total_return_trays * 125;

        $updateOrderItemSql = "UPDATE order_items
            SET 
                return_reason = ?,
                return_date = ?,
                return_qty = return_qty + ?,
                quantity = GREATEST(quantity - ?, 0)
            WHERE order_id = ?";
        $updateOrderItemStmt = $conn->prepare($updateOrderItemSql);
        $updateOrderItemStmt->bind_param("ssiii", $return_reason, $return_date, $return_trays_in_seeds, $return_trays_in_seeds, $order_id);
        $updateOrderItemStmt->execute();
        $updateOrderItemStmt->close();
    }

    // 🧾 Update orders total & balance
    if ($total_return_amount > 0) {
        $fetchOrderSql = "SELECT total_amount, advance_payment FROM orders WHERE order_id = ?";
        $fetchOrderStmt = $conn->prepare($fetchOrderSql);
        $fetchOrderStmt->bind_param("i", $order_id);
        $fetchOrderStmt->execute();
        $orderData = $fetchOrderStmt->get_result()->fetch_assoc();
        $fetchOrderStmt->close();

        $updated_total_amount = max(($orderData['total_amount'] - $total_return_amount), 0);
        $updated_balance = max(($updated_total_amount - $orderData['advance_payment']), 0);

        $updateOrderSql = "UPDATE orders SET total_amount = ?, balance = ? WHERE order_id = ?";
        $updateOrderStmt = $conn->prepare($updateOrderSql);
        $updateOrderStmt->bind_param("dii", $updated_total_amount, $updated_balance, $order_id);
        $updateOrderStmt->execute();
        $updateOrderStmt->close();
    }

    $conn->commit();

    echo json_encode([
        'success' => true,
        'message' => 'Return processed successfully.',
        'returned_trays' => $total_return_trays,
        'total_return_amount' => $total_return_amount
    ]);
} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Transaction failed: ' . $e->getMessage()]);
}

$conn->close();
?>
