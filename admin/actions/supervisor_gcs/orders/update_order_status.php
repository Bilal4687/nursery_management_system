<?php
require_once '../../../../config/database.php';

if (isset($_POST['order_id'], $_POST['new_status'])) {
    $lotId = $_POST['order_id'];
    $newStatus = $_POST['new_status'];

    // Prepare the SQL statement
    $sql = "UPDATE orders SET order_status = ? WHERE order_id = ?";
    
    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $newStatus, $lotId);
    
    // Execute the statement
    if ($stmt->execute()) {
        echo "Status updated successfully.";
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
} else {
    echo "Lot ID and new status not provided.";
}
?>
