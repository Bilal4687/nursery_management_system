<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include your database connection file
    include_once "../../../config/database.php";

    // Get form data
    $transport_id = $_POST['transport_id'];
    $driver_name = $_POST['driver_name'];
    $vehicle_no = $_POST['vehicle_no'];
    $entry_reading = $_POST['entry_reading'];
    $exit_reading = $_POST['exit_reading'];
    $platform_no = $_POST['platform_no'];
    

    // Update transport details in the database
     $sql = "UPDATE transports 
                SET driver_name = '$driver_name',
                     vehicle_no = '$vehicle_no', 
                     entry_reading = '$entry_reading',
                     exit_reading = '$exit_reading', 
                     platform_no = '$platform_no' 
                     WHERE transport_id = $transport_id";

    if (mysqli_query($conn, $sql)) {
    //     // Transport details updated successfully
    //     // Example: Redirect after successful submission
    header("Location: ../../transport_list.php");
    exit();
    } else {
        // Error updating transport details
        echo "Error: " . $sql . "<br>" . mysqli_error($conn);
    }

    // Close database connection
    mysqli_close($conn);
} else {
    // Redirect to an error page or handle the situation where the form wasn't submitted
    echo "Form submission error";
}
?>
