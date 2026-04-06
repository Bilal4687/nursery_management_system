<?php
include_once "../../../config/database.php";

if (isset($_POST['order_id'])) {
    $order_id = $_POST['order_id'];

    // Get the delivery ID for this order
    $query = "SELECT delivery_id FROM delivery WHERE order_id = ? ORDER BY delivery_id DESC LIMIT 1";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $order_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $delivery_id = $row['delivery_id'];

        // Fetch the lots that contributed trays for this delivery
        $mappingQuery = "SELECT lot_no, sorting_id, tray_assigned FROM delivery_mapping WHERE delivery_id = ?";
        $mapStmt = $conn->prepare($mappingQuery);
        $mapStmt->bind_param("i", $delivery_id);
        $mapStmt->execute();
        $mapResult = $mapStmt->get_result();

        $lots = [];
        while ($lotRow = $mapResult->fetch_assoc()) {
            $lots[] = $lotRow;
        }

        echo json_encode(['success' => true, 'lots' => $lots]);
    } else {
        echo json_encode(['success' => false, 'message' => 'No delivery found for order.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Order ID missing.']);
}

$conn->close();
?>
