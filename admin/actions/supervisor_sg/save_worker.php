<?php
// Include your database connection file here
include '../../../config/database.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $lot_no = $_POST['lot_no'];
    $lot_sg_id = $_POST['lot_sg_id'];
    $lot_status = $_POST['lot_status'];
    $working_date = date('Y-m-d', strtotime($_POST['working_date'])); // Format the date as YYYY-MM-DD
    $worker_name = $_POST['worker_name'];
    $working_hr = $_POST['working_hr'];

    // Construct the SQL query
    $sql = "INSERT INTO lot_sg__worker (lot_no, lot_sg_id, lot_status, worker_name, working_date, working_hr) VALUES ('$lot_no', '$lot_sg_id', '$lot_status', '$worker_name', '$working_date', '$working_hr')";

    // Perform the SQL query
    if (mysqli_query($conn, $sql)) {
        // If insertion is successful, get the last inserted ID
        $inserted_id = mysqli_insert_id($conn);

        // Construct the response array
        $response = array(
            'status' => 'success',
            'message' => 'Worker added successfully.',
            'inserted_id' => $inserted_id  // Include the inserted ID in the response
        );
        echo json_encode($response); // Send the response as JSON
    } else {
        // If an error occurs during insertion, send an error response
        $response = array(
            'status' => 'error',
            'message' => 'Error adding worker.'
        );
        echo json_encode($response); // Send the error response as JSON
    }
} else {
    // Handle the case where the form was not submitted properly
    $response = array(
        'status' => 'error',
        'message' => 'Form submission error.'
    );
    echo json_encode($response); // Send the error response as JSON
}

// Close the database connection if needed
mysqli_close($conn);
?>
