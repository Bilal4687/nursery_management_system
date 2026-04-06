<?php
require '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get input values from the form
    $name = trim($_POST['name']);
    $contact = !empty($_POST['contact']) ? trim($_POST['contact']) : null; // Optional
    $aadhar_no = !empty($_POST['aadhar_no']) ? trim($_POST['aadhar_no']) : null; // Optional

    // Validate required fields
    if (empty($name)) {
        $_SESSION['status'] = "Worker name is required.";
        $_SESSION['status_code'] = "error";
        header('Location: ../../worker_management.php');
        exit();
    }

    try {
        // Prepare SQL statement to avoid SQL injection
        $stmt = $conn->prepare("INSERT INTO workers (name, contact, aadhar_no) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $contact, $aadhar_no);

        // Execute the query
        if ($stmt->execute()) {
            // Success message
            $_SESSION['status'] = "Worker added successfully!";
            $_SESSION['status_code'] = "success";
        } else {
            // Error message if query fails
            $_SESSION['status'] = "Error while adding worker: " . $stmt->error;
            $_SESSION['status_code'] = "error";
        }

        // Close the statement
        $stmt->close();
    } catch (Exception $e) {
        // Handle any unexpected errors
        $_SESSION['status'] = "An error occurred: " . $e->getMessage();
        $_SESSION['status_code'] = "error";
    }

    // Redirect back to the workers page
    header('Location: ../../worker_management.php');
    exit();
} else {
    // If the request method is not POST, redirect to the workers page
    $_SESSION['status'] = "Invalid request.";
    $_SESSION['status_code'] = "error";
    header('Location: ../../worker_management.php');
    exit();
}


?>