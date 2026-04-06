<?php
require '../../../config/database.php';


$clientId = mysqli_real_escape_string($conn, $_POST['id']);

$businessName = mysqli_real_escape_string($conn, $_POST['Business_Name']);
$nickName = mysqli_real_escape_string($conn, $_POST['nick_name']);
$address = mysqli_real_escape_string($conn, $_POST['Address']);
$contactPerson = mysqli_real_escape_string($conn, $_POST['Contact_Person']);
$phone = mysqli_real_escape_string($conn, $_POST['Phone']);
$email = mysqli_real_escape_string($conn, $_POST['Email']);
$paymentMode = mysqli_real_escape_string($conn, $_POST['Payment_Mode']);
$gstNo = mysqli_real_escape_string($conn, $_POST['GST_No']);
$panNo = mysqli_real_escape_string($conn, $_POST['PAN_No']);


    // Update the existing client's information
    $sql = "UPDATE clients SET Business_Name = '$businessName', nick_name = '$nickName', Address = '$address',
            Contact_Person = '$contactPerson', Phone = '$phone', Email = '$email', Payment_Mode = '$paymentMode',
            GST_No = '$gstNo', PAN_No = '$panNo' WHERE client_id = $clientId";

    $successMessage = "Client updated successfully!";
    $redirectLocation = '../../clients.php';

if (mysqli_query($conn, $sql)) {
    // Set a success message
    $_SESSION['status'] = $successMessage;
    $_SESSION['status_code'] = "success";
    header("Location: $redirectLocation");
    exit();
} else {
    // Set an error message if the operation fails
    $_SESSION['status'] = "Error: " . mysqli_error($conn);
    $_SESSION['status_code'] = "error";
    header("Location: $redirectLocation");
    exit();
}

// Close the database connection
mysqli_close($conn);
?>
