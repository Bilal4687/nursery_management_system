<?php
require '../../../config/database.php';

// Function to add logs with Kolkata, India time
function addLog($user_id, $action, $item_type, $item_id, $details)
{
    global $conn;

    // Set the time zone to Kolkata, India
    date_default_timezone_set('Asia/Kolkata');

    // Get the current date and time in Kolkata, India
    $timestamp = date('Y-m-d H:i:s');

    $sql = "INSERT INTO logs (user_id, action, item_type, item_id, details, created_at) VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isssss", $user_id, $action, $item_type, $item_id, $details, $timestamp);

    if ($stmt->execute()) {
        return true;
    } else {
        return false;
    }
}

if (isset($_POST['form_type']) && $_POST['form_type'] === 'add_jobs') {
    // Get the form input values
    $job_title = mysqli_real_escape_string($conn, $_POST['title']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $size_value = mysqli_real_escape_string($conn, $_POST['Size']);
    $Metric = mysqli_real_escape_string($conn, $_POST['Metric']);
    $size = $size_value . ' ' . $Metric;
    $quantity = mysqli_real_escape_string($conn, $_POST['Qty']);
    $assigned_to = mysqli_real_escape_string($conn, $_POST['user_id']);
    $client_id = mysqli_real_escape_string($conn, $_POST['client']);
    $vendor_id = empty($_POST['vendor_id']) ? null : mysqli_real_escape_string($conn, $_POST['vendor_id']);
    $start_date = mysqli_real_escape_string($conn, $_POST['Start_date']);
    $end_date = mysqli_real_escape_string($conn, $_POST['End_date']);
    $job_status = mysqli_real_escape_string($conn, $_POST['status']);
    $job_priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $job_path = mysqli_real_escape_string($conn, $_POST['Job_Path']);
    $bill_amount = mysqli_real_escape_string($conn, $_POST['Billing_Amount']);

    // Insert the data into the jobs table
    $sql = "INSERT INTO jobs (job_title, service, size, quantity, assigned_to, client_id, vendor_id, start_date, end_date, job_status,priority, job_path)
            VALUES ('$job_title', '$service', '$size', '$quantity', '$assigned_to', '$client_id', " . ($vendor_id !== null ? "'$vendor_id'" : "NULL") . ", '$start_date', '$end_date', '$job_status','$job_priority', '$job_path')";


    if (mysqli_query($conn, $sql)) {
        // Get the ID of the inserted job
        $job_id = mysqli_insert_id($conn);

        $user_id = $_SESSION['user_id']; // Replace with the actual user ID

        // Add log when a new job is created
        $action = "Job Create";
        $item_type = "Job";
        $details = "Created a new job with ID: " . $job_id;

        addLog($user_id, $action, $item_type, $job_id, $details);

        // Set a success message
        $_SESSION['status'] = "New Job created!";
        $_SESSION['status_code'] = "success";
    } else {
        // Set an error message if the insertion fails
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
    }

    mysqli_close($conn);

    // Redirect to the appropriate page
    header('Location: ../../Jobs.php');
}
