<?php
include_once "../../../config/database.php";

$order_id = $_POST['order_id'] ?? '';

if (!$order_id) {
    echo json_encode([]);
    exit;
}

$query = "SELECT 
        dm.sorting_id,
        dm.lot_no,
        lgm.qty AS total_sowed,
        dm.tray_assigned AS tray_given
    FROM delivery d
    JOIN delivery__mapping dm ON d.delivery_id = dm.delivery_id
    JOIN lot_sorting ls ON dm.sorting_id = ls.sorting_id
    JOIN lot_gcs__mapping lgm ON ls.lot_gcs_id = lgm.lot_gcs_id
    WHERE d.order_id = ?
";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $order_id);
$stmt->execute();
$result = $stmt->get_result();

$lots = [];
while ($row = $result->fetch_assoc()) {
    $lots[] = $row;
}

echo json_encode($lots);
$conn->close();
?>
