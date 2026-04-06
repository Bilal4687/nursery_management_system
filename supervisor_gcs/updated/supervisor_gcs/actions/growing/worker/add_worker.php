<?php
// Your database connection code goes here
require_once('../../../../config/database.php');

// Check if the request is a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if worker_name and lot_gcs_id are set in the POST data
    if (isset($_POST["worker_name"]) && isset($_POST["lot_gcs_id"])) {
        // Sanitize input data
        $workerName = htmlspecialchars($_POST["worker_name"]);
        $lotGcsId = htmlspecialchars($_POST["lot_gcs_id"]);
        $LotNumber = htmlspecialchars($_POST["lot_no"]);
        
        $phase = 'Growing & Caring';
        // Prepare and execute SQL statement to insert worker into the lot_gcs__worker table
        $query = "INSERT INTO lot_gcs__worker (worker_name, lot_gcs_id, lot_no, phase) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("siss", $workerName, $lotGcsId, $LotNumber, $phase);

        if ($stmt->execute()) {
            // If the insert query was successful
            // Return success response
            echo json_encode(array("status" => "success", "message" => "Worker added successfully."));
        } else {
            // If the insert query failed
            // Return error response
            echo json_encode(array("status" => "error", "message" => "Error adding worker."));
        }

        // Close statement
        $stmt->close();
    } else {
        // If worker_name and lot_gcs_id are not set in the POST data
        // Return error response
        echo json_encode(array("status" => "error", "message" => "Invalid request."));
    }
} else {
    // If the request is not a POST request
    // Return error response
    echo json_encode(array("status" => "error", "message" => "Invalid request method."));
}
// Close database connection
$conn->close();
?>
