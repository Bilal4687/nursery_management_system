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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $jobId = $_POST['id']; // Assuming you have a hidden input field with job_id
    $jobTitle = mysqli_real_escape_string($conn, $_POST['title']);
    $service = mysqli_real_escape_string($conn, $_POST['service']);
    $size = mysqli_real_escape_string($conn, $_POST['Size']);
    $quantity = mysqli_real_escape_string($conn, $_POST['Qty']);
    $assignedTo = mysqli_real_escape_string($conn, $_POST['user_id']);
    $clientId = mysqli_real_escape_string($conn, $_POST['client']);
    $vendorId = isset($_POST['vendor_id']) && $_POST['vendor_id'] !== '' ? mysqli_real_escape_string($conn, $_POST['vendor_id']) : 'NULL';
    $startDate = mysqli_real_escape_string($conn, $_POST['Start_date']);
    $endDate = mysqli_real_escape_string($conn, $_POST['End_date']);
    $jobStatus = mysqli_real_escape_string($conn, $_POST['job_status']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);
    $jobPath = mysqli_real_escape_string($conn, $_POST['Job_Path']);
    $billAmount = mysqli_real_escape_string($conn, $_POST['Billing_Amount']);
    $billingMode = mysqli_real_escape_string($conn, $_POST['Billing_Mode']);
    $billNumber = mysqli_real_escape_string($conn, $_POST['Billing_Number']);
    $billingStatus = mysqli_real_escape_string($conn, $_POST['Billing_Status']);
    $collection = mysqli_real_escape_string($conn, $_POST['Collection']);

    // Construct the SQL query
    $sql = "UPDATE jobs SET job_title='$jobTitle', service='$service', size='$size', quantity='$quantity', assigned_to='$assignedTo', client_id='$clientId', vendor_id=$vendorId, start_date='$startDate', end_date='$endDate', job_status='$jobStatus', priority='$priority', job_path='$jobPath', bill_amount='$billAmount', billing_mode='$billingMode', bill_number='$billNumber', billing_status='$billingStatus', collection='$collection' WHERE job_id='$jobId'";

    // Execute the SQL query
    if (mysqli_query($conn, $sql)) {

        // Get the user_id from your authentication system (replace with your actual code)
        $user_id = $_SESSION['user_id']; // Replace with the actual user ID

        // Add log when a job is updated
        $action = "Job Update";
        $item_type = "Job";
        $details = "Updated job with ID: " . $jobId;

        addLog($user_id, $action, $item_type, $jobId, $details);

        // Set a success message
        $_SESSION['status'] = "Record Updated!";
        $_SESSION['status_code'] = "success";

        // Redirect to the appropriate page
        header('Location: ../../Jobs.php');
    } else {
        // Set an error message if the update fails
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
    }

    mysqli_close($conn);
} else {
    echo "Invalid request method. Please use a POST request to update the job.";
}
