<?php
require '../../../config/database.php'; 

// Check if the form is submitted
if (isset($_POST["order_id"]) && !empty($_POST["order_id"])) {
    // Retrieve form data and sanitize inputs
    $order_id = intval($_POST["order_id"]);
    $driver_name = htmlspecialchars($_POST["driver_name"]);
    $vehicle_no = htmlspecialchars($_POST["vehicle_no"]);
    $entry_reading = intval($_POST["entry_reading"]);
    $exit_reading = intval($_POST["exit_reading"]);
    $platform_no = htmlspecialchars($_POST["platform_no"]);
    $out_date = htmlspecialchars($_POST["out_date"]);

    // Example: Insert data into the database using direct query
     $sql = "INSERT INTO transports (order_id, 
                                    driver_name, 
                                    vehicle_no, 
                                    entry_reading, 
                                    exit_reading, 
                                    platform_no, 
                                    out_date) 
            VALUES ($order_id, 
                    '$driver_name', 
                    '$vehicle_no', 
                    $entry_reading,
                     $exit_reading, 
                     '$platform_no',
                     '$out_date')";
    
    if ($conn->query($sql) === TRUE) {
        // Redirect after successful submission
        header("Location: ../../transport_list.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    echo 'Else section '. $order_id;
    die();
    // Redirect if accessed directly without form submission
    header("Location: ../../dd_officer_orders.php"); // Redirect to appropriate page
    exit();
}

?>
