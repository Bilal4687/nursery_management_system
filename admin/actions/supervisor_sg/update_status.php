<?php
require '../../../config/database.php'; // Include your database connection here

// Function to add logs
function addLog($user_id, $action, $item_type, $item_id, $details)
{
    global $conn;

    $sql = "INSERT INTO logs (user_id, action, item_type, item_id, details) VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("issss", $user_id, $action, $item_type, $item_id, $details);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

// Fetch the POST data
$id = $_POST['id'];
$column = $_POST['column'];
$value = $_POST['value'];

if (isset($_POST['from']) && $_POST['from'] == 'project') {
    // Update the record
    $sql = "UPDATE jobs SET " . $column . " = '" . $value . "'";

    // If the selected job_status is 'Done', update end_date to the current date
    if ($column == "job_status" && $value == "Done") {
        $sql .= ", end_date = CURDATE()";
    }

    $sql .= " WHERE job_id = " . $id;

    if (mysqli_query($conn, $sql)) {
        // Get the user_id from your authentication system (replace with your actual code)
        $user_id = $_SESSION['user_id']; // Replace with the actual user ID

        // Add log when a record is updated
        $action = "Job Status";
        $item_type = "Job";
        $details = "Updated job record with ID: " . $id . " Updated " . $column . ":" . $value;

        addLog($user_id, $action, $item_type, $id, $details);

        echo "Record updated successfully!";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
} else {
    // Update the record for a different table (e.g., 'task')
    $sql = "UPDATE task SET " . $column . " = '" . $value . "'";

    // If the selected job_status is 'Done', update end_date to the current date
    if ($column == "job_status" && $value == "Done") {
        $sql .= ", end_date = CURDATE()";
    }

    $sql .= " WHERE job_id = " . $id;

    if (mysqli_query($conn, $sql)) {
        // Get the user_id from your authentication system (replace with your actual code)
        $user_id = $_SESSION['user_id']; // Replace with the actual user ID

        // Add log when a record is updated
        $action = "Record Update";
        $item_type = "Task";
        $details = "Updated task record with ID: " . $id;

        addLog($user_id, $action, $item_type, $id, $details);

        echo "Record updated successfully";
    } else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}

// Close the database connection
mysqli_close($conn);
