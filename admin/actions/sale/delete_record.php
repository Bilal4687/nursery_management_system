<?php

require '../../../config/database.php';

// Function to add logs
function addLog($user_id, $action, $item_type, $item_id, $details)
{
    global $conn;

    // Set the timezone to Kolkata, India
    date_default_timezone_set('Asia/Kolkata');

    $current_time = date('Y-m-d H:i:s');

    $sql = "INSERT INTO logs (user_id, action, item_type, item_id, details, created_at) VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssss", $user_id, $action, $item_type, $item_id, $details, $current_time);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

if (isset($_POST['id'])) {
    $job_id = $_POST['id'];

    // Get the user_id from your authentication system (replace with your actual code)
    $user_id = $_SESSION['user_id'];

    // Use prepared statements to prevent SQL injection
    $stmt = $conn->prepare("DELETE FROM jobs WHERE job_id = ?");
    $stmt->bind_param("i", $job_id);

    if ($stmt->execute()) {
        // Add log when the job is deleted
        $action = "Job Delete";
        $item_type = "Job";
        $details = "Deleted job with ID: " . $job_id;

        addLog($user_id, $action, $item_type, $job_id, $details);

        echo 'success'; // Return 'success' on successful deletion
    } else {
        echo 'error'; // Return an error message on failure
    }

    $stmt->close();
}

// Close the database connection
$conn->close();
