<?php
require '../../config/database.php';
// Check if form is submitted via POST method
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve form data
    $customer_id = $_POST['customer_id'];
    $customer_name = $_POST['name'];
    $customer_mobile = $_POST['mobile'];
    $customer_village = $_POST['village'];
    $customer_taluka = $_POST['taluka'];
    $customer_district = $_POST['district'];
    $alternate_customer_mobile = $_POST['alternate_mobile'];


    // Prepare SQL query to update customer details
    $update_query = "UPDATE customers SET customer_name = ?, customer_mobile = ?, alternate_customer_mobile = ?,customer_village = ?, customer_taluka = ?, customer_district = ? WHERE customer_id = ?";
    $stmt = $conn->prepare($update_query);
    $stmt->bind_param("ssssssi", $customer_name, $customer_mobile, $alternate_customer_mobile, $customer_village, $customer_taluka, $customer_district, $customer_id);

    // Execute the query
    if ($stmt->execute()) {
        // Set success message
        $_SESSION['status'] = "Customer details updated successfully!";
        $_SESSION['status_code'] = "success";
    } else {
        // Set error message
        $_SESSION['status'] = "Error updating customer details. Please try again.";
        $_SESSION['status_code'] = "error";
    }

    // Close the statement
    $stmt->close();

    // Redirect to customers page with status message
    header('Location: ../Customers.php');
    exit();
} else {
    // If the form is not submitted via POST method, redirect to error page or home page
    header("Location: ../error.php");
    exit();
}

// Close the database connection
$conn->close();
?>