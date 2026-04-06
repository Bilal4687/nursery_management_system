<?php
// Assuming you have a database connection established
// Include/configure your database connection file here
require_once('../../../../config/database.php');

// Check if worker_id is set and not empty
if(isset($_POST['worker_id']) && !empty($_POST['worker_id'])) {
    // Sanitize the input to prevent SQL injection
    $worker_id = $_POST['worker_id'];
    $lot_gcs_id = $_POST['lot_gcs_id'];

    // Your SQL delete query to delete the worker
    $sql = "DELETE FROM lot_gcs__worker WHERE worker_id = ? AND lot_gcs_id = ?";

    try {
        // Prepare the SQL statement
        $stmt = $conn->prepare($sql);
        
        // Bind the worker_id parameter
        $stmt->bind_param('ii', $worker_id, $lot_gcs_id);
        
        // Execute the query
        if($stmt->execute()) {
            // Worker deleted successfully
            echo json_encode(['status' => 'success']);
        } else {
            // Failed to delete worker
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete worker.']);
        }
    } catch(Exception $e) {
        // Catch any database errors
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    // Worker_id not provided or empty
    echo json_encode(['status' => 'error', 'message' => 'Worker ID not provided.']);
}
?>
