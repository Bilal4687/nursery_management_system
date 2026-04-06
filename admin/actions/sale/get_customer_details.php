<?php

require_once '../../../config/database.php';



// Check if the customer ID parameter is provided
if (isset($_GET['id'])) {
    $customerId = $_GET['id'];

    // Fetch customer details based on the provided customer ID
    $sql = "SELECT * FROM customers WHERE customer_id = $customerId";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        // Fetch customer data
        $customerData = mysqli_fetch_assoc($result);

        // Output customer details as JSON
        header('Content-Type: application/json');
        echo json_encode($customerData);
    } else {
        // No customer found with the provided ID
        echo json_encode(array('error' => 'No customer found with the provided ID.'));
    }
} else {
    // No customer ID parameter provided
    echo json_encode(array('error' => 'No customer ID provided.'));
}

// Close the database connection
mysqli_close($conn);
?>
