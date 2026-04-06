<?php
include '../../../config/database.php'; // Ensure database connection

$order_id = $_POST['order_id'];
$status = $_POST['status'];

// Prepare update query
$sql = "UPDATE orders SET order_status = ?, order_closed_date = NOW() WHERE order_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $status, $order_id);

$response = [];
if ($stmt->execute()) {
    $response['success'] = true;
} else {
    $response['success'] = false;
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>
