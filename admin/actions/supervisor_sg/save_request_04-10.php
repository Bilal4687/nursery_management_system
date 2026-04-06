<?php
// Include your database connection file here
include '../../../config/database.php';
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Check if all required fields are present
    if (isset($_POST['supervisor_user_id'])) {
        
        // Retrieve data from the form
        // $request_for = $_POST['request_for'];
        $request_for = "Demand";
        // $lot_no = $_POST['lot_no'];
        $lot_no = null;
        // $parent_category = $_POST['parent_category'];
        // $seed_id = $_POST['seed_id'];
        $seed_variety_id = $_POST['seed_variety_id'];
        // $packets_size = $_POST['packets_size'];
        $packets_qty = $_POST['packets_qty'];
        $tray_item_id = $_POST['tray_item_id'];
        $tray_quantity_requested = $_POST['tray_quantity_requested'];
        $coco_item_id = $_POST['coco_item_id'];
        $coco_quantity_requested = $_POST['coco_quantity_requested'];
        $request_status = "Demand Pending";
        $supervisor_user_id = $_POST['supervisor_user_id'];
        $supervisor_unit = $_SESSION['unit'];
        
        // Now you can perform database operations or any other necessary actions with the collected data
        
        // For example, you could insert the data into a database table
        // Sample database connection assuming you have already connected to your database
        // $conn = mysqli_connect($servername, $username, $password, $dbname);

        // Check if connection is successful
        // if (!$conn) {
        //     die("Connection failed: " . mysqli_connect_error());
        // }
        
        // Sample SQL query to insert data into a table named 'request'
        $sql = "INSERT INTO request (request_for, lot_no, shed, item_id, quantity_requested, tray_item_id, tray_quantity_requested, coco_item_id, coco_quantity_requested, request_status, supervisor_user_id) VALUES ('$request_for', '$lot_no', '$supervisor_unit', '$seed_variety_id', '$packets_qty', '$tray_item_id', '$tray_quantity_requested', '$coco_item_id', '$coco_quantity_requested', '$request_status', '$supervisor_user_id')";

        if (mysqli_query($conn, $sql)) {
            echo "Request saved successfully";
        } else {
            echo "Error: " . $sql . "<br>" . mysqli_error($conn);
        }

        // Close the database connection
        mysqli_close($conn);
        
        // Instead of echoing success or error messages, you could redirect the user to a success page or display a message on the current page
        
        // For example, redirect to a success page
        header("Location: ../../request.php");
        exit();
        
    } else {
        // Handle case where required fields are not present
        echo "Some required fields are missing";
    }
} else {
    // Handle case where form is not submitted via POST method
    echo "Form not submitted";
}

?>
