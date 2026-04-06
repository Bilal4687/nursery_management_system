<?php
// Assuming you have a database connection established
// Include/configure your database connection file here
require_once('../config/database.php');

// Check if worker_id is set and not empty
if (isset($_GET['worker_id']) && !empty($_GET['worker_id'])) {
    // Sanitize the input to prevent SQL injection
    $worker_id = $_GET['worker_id'];

    // Your SQL delete query to delete the worker
    $sql = "DELETE FROM lot_sg__worker WHERE worker_id = ?";

    try {
        // Prepare the SQL statement
        $stmt = $conn->prepare($sql);

        // Bind the worker_id parameter
        $stmt->bind_param('i', $worker_id);

        // Execute the query
        if ($stmt->execute()) {
            // Worker deleted successfully
            $lot_sg_id = $_GET['lot_sg_id']; // Assuming the lot_sg_id is passed as a POST parameter too
            header("Location: supervisor_sg_edit_sowing.php?id=$lot_sg_id");
        } else {
            // Failed to delete worker
            echo json_encode(['status' => 'error', 'message' => 'Failed to delete worker.']);
        }
    } catch (Exception $e) {
        // Catch any database errors
        echo json_encode(['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    // Worker_id not provided or empty
    echo json_encode(['status' => 'error', 'message' => 'Worker ID not provided.']);
}
