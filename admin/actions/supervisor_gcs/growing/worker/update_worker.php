<?php
require_once('../../../../config/database.php');
// Check if the request is a POST request
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if worker_id and worker_name are set in the POST data
    if (isset($_POST["worker_id"]) && isset($_POST["worker_name"])) {
        // Sanitize input data
        $worker_id = htmlspecialchars($_POST["worker_id"]);
        $worker_name = htmlspecialchars($_POST["worker_name"]);
        $worker_hours = htmlspecialchars($_POST["working_hours"]);
        
        // Your database connection code goes here
        // Replace database_connection.php with your actual file containing database connection logic

        // Update worker details in the database
        $query = "UPDATE lot_gcs__worker SET worker_name = ?, working_hours = ? WHERE worker_id = ?";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssi", $worker_name, $worker_hours ,$worker_id);

        if ($stmt->execute()) {
            // If the update query was successful
            // Return success response
            echo json_encode(array("status" => "success", "message" => "Worker details updated successfully."));
            exit;
        } else {
            // If the update query failed
            // Return error response
            echo json_encode(array("status" => "error", "message" => "Error updating worker details."));
            exit;
        }
    } else {
        // If worker_id and worker_name are not set in the POST data
        // Return error response
        echo json_encode(array("status" => "error", "message" => "Invalid request."));
        exit;
    }
} else {
    // If the request is not a POST request
    // Return error response
    echo json_encode(array("status" => "error", "message" => "Invalid request method."));
    exit;
}
?>