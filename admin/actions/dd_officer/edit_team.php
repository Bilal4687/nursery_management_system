<?php
require '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Define your upload directory
    $uploadDirectory = "../../../assets/uploads/";

    // Get form data
    $id = $_POST['id'];
    $username = $_POST['username'];
    $email = $_POST['email'];
    $DOB = $_POST['DOB'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $role = $_POST['role'];
    $AadharNo = $_POST['AadharNo'];
    $PanNo = $_POST['PanNo'];
    $status = $_POST['status'];
    
    // Get the old image file paths
    $oldAvatar = $_POST['avatar_Old'];
    $oldAadharPhoto = $_POST['Old_AadharPhoto'];
    $oldPanPhoto = $_POST['Old_PanPhoto'];

    // Initialize updated image file paths
    $avatarFileName = $oldAvatar;
    $AadharPhotoFileName = $oldAadharPhoto;
    $PanPhotoFileName = $oldPanPhoto;

    // Check if a new avatar file was uploaded
    if ($_FILES['avatar']['error'] === 0) {
        $avatarFileName = $uploadDirectory . basename($_FILES['avatar']['name']);
        move_uploaded_file($_FILES['avatar']['tmp_name'], $avatarFileName);
    }

    // Check if a new Aadhar Photo file was uploaded
    if ($_FILES['AadharPhoto']['error'] === 0) {
        $AadharPhotoFileName = $uploadDirectory . basename($_FILES['AadharPhoto']['name']);
        move_uploaded_file($_FILES['AadharPhoto']['tmp_name'], $AadharPhotoFileName);
    }

    // Check if a new Pan Photo file was uploaded
    if ($_FILES['PanPhoto']['error'] === 0) {
        $PanPhotoFileName = $uploadDirectory . basename($_FILES['PanPhoto']['name']);
        move_uploaded_file($_FILES['PanPhoto']['tmp_name'], $PanPhotoFileName);
    }

    // Update the data in your database (modify this part based on your database structure)
    $query = "UPDATE users SET username = '$username', email = '$email', DOB = '$DOB', phone = '$phone', password = '$password', user_type = '$role', AadharNo = '$AadharNo', PanNo = '$PanNo', avatar = '$avatarFileName', Adhar_img = '$AadharPhotoFileName', PAN_img = '$PanPhotoFileName', status = '$status' WHERE user_id = $id";

    // Execute the query
    if (mysqli_query($conn, $query)) {
        // Success, you can redirect or display a success message
        header("Location: ../../users.php"); // Replace with the URL you want to redirect to
    } else {
        // Error occurred, handle it accordingly
        echo "Error: " . mysqli_error($conn);
    }
} else {
    // Redirect or display an error message for invalid request
    header("Location: error.php");
}
?>
