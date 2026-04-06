<?php
    require_once '../../../config/database.php'; // Include your database connection here


// Check if the form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input values from the form
    $worker_id = intval($_POST['worker_id']);
    $name = trim($_POST['name']);
    $contact = !empty($_POST['contact']) ? trim($_POST['contact']) : null; // Optional
    $aadhar_no = !empty($_POST['aadhar_no']) ? trim($_POST['aadhar_no']) : null; // Optional

    // Validate required fields
    if (empty($name)) {
        $_SESSION['status'] = "Worker name is required.";
        $_SESSION['status_code'] = "error";
        header('Location: ../../edit_worker2.php?id=' . $worker_id);
        exit();
    }

    try {
        // Prepare SQL statement to update the worker's details
        $sql = "UPDATE workers SET name = ?, contact = ?, aadhar_no = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssi", $name, $contact, $aadhar_no, $worker_id);

        // Execute the query
        if ($stmt->execute()) {
            // Success message
            $_SESSION['status'] = "Worker details updated successfully!";
            $_SESSION['status_code'] = "success";
        } else {
            // Error message if query fails
            $_SESSION['status'] = "Error while updating worker: " . $stmt->error;
            $_SESSION['status_code'] = "error";
        }

        // Close the statement
        $stmt->close();
    } catch (Exception $e) {
        // Handle any unexpected errors
        $_SESSION['status'] = "An unexpected error occurred: " . $e->getMessage();
        $_SESSION['status_code'] = "error";
    }

    // Redirect back to the workers list
    header('Location: ../../worker_management.php');
    exit();
} else {
    // Redirect to the workers page if accessed without POST
    $_SESSION['status'] = "Invalid request.";
    $_SESSION['status_code'] = "error";
    header('Location: ../../worker_management.php');
    exit();
}
