<?php
// Include your database connection file
require_once '../../config/database.php';

// Get form data
$customer_name = $_POST['customer_name'];
$customer_mobile = $_POST['customer_mobile'];
$customer_village = $_POST['customer_village'];
$customer_taluka = $_POST['customer_taluka'];
$customer_district = $_POST['customer_district'];
$alternate_customer_mobile = $_POST['alternate_customer_mobile'];


// Insert data into database
$sql = "INSERT INTO customers (customer_name, customer_mobile, alternate_customer_mobile, customer_village, customer_taluka, customer_district)
        VALUES ('$customer_name', '$customer_mobile', '$alternate_customer_mobile', '$customer_village', '$customer_taluka', '$customer_district')";

if ($conn->query($sql) === TRUE) {
    $_SESSION['status'] = "New customer added successfully";
    $_SESSION['status_code'] = "success";
} else {
    $_SESSION['status'] = "Error: " . $sql . "<br>" . $conn->error;
    $_SESSION['status_code'] = "error";
}

$conn->close();

// Redirect back to the main page
header('Location: ../Customers.php');
exit();