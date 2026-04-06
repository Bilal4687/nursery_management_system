<?php
require '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Retrieve data from the form
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $Services = mysqli_real_escape_string($conn, $_POST['Services']);
    $JobContactPerson = mysqli_real_escape_string($conn, $_POST['JobContactPerson']);
    $JobContactNo = mysqli_real_escape_string($conn, $_POST['JobContactNo']);
    $AccountContactPerson = mysqli_real_escape_string($conn, $_POST['AccountContactPerson']);
    $AccountContactNo = mysqli_real_escape_string($conn, $_POST['AccountContactNo']);
    $Owner = mysqli_real_escape_string($conn, $_POST['Owner']);
    $OwnerContactNo = mysqli_real_escape_string($conn, $_POST['OwnerContactNo']);
    $Email = mysqli_real_escape_string($conn, $_POST['Email']);
    $GST_No = mysqli_real_escape_string($conn, $_POST['GST_No']);
    $PAN_No = mysqli_real_escape_string($conn, $_POST['PAN_No']);

    // Construct the SQL query for insertion
    $sql = "INSERT INTO vendors (name, Services, JobContactPerson, JobContactNo, AccountContactPerson, AccountContactNo, Owner, OwnerContactNo, Email, GST_No, PAN_No) 
            VALUES ('$name', '$Services', '$JobContactPerson', '$JobContactNo', '$AccountContactPerson', '$AccountContactNo', '$Owner', '$OwnerContactNo', '$Email', '$GST_No', '$PAN_No')";

    // Execute the SQL query
    if (mysqli_query($conn, $sql)) {
        // Set a success message
        $_SESSION['status'] = "Vendor added successfully!";
        $_SESSION['status_code'] = "success";
        header('Location: ../../vendors.php'); // Redirect to the appropriate page after insertion
        exit();
    } else {
        // Set an error message if the insertion fails
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
        header('Location: ../../vendors.php'); // Redirect to the appropriate page with an error message
        exit();
    }
} else {
    // Handle the case where the form wasn't submitted via POST
    // Redirect or display an error message as needed
}
// Close the database connection
mysqli_close($conn);
