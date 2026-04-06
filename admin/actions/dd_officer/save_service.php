<?php
require '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = isset($_POST['service_id']) ? (int)$_POST['service_id'] : 0;
    $service_name = mysqli_real_escape_string($conn, $_POST['service_name']);

    if ($serviceId > 0) {
        // Update an existing service
        $sql = "UPDATE services SET service_name = '$service_name' WHERE service_id = $serviceId";
        $actionMessage = "updated successfully!";
    } else {
        // Insert a new service
        $sql = "INSERT INTO services (service_name) VALUES ('$service_name')";
        $actionMessage = "added successfully!";
    }

    if (mysqli_query($conn, $sql)) {
        $_SESSION['status'] = "Service $actionMessage";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
    }

    // Close the database connection
    mysqli_close($conn);

    // Redirect back to the services page or any appropriate location
    header('Location: ../../services.php');
} else {
    echo "Invalid request method. Please use a POST request to add or update a service.";
}
?>