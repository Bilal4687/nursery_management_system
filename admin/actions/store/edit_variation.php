<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection file
    require '../../../config/database.php';

    // Validate input
    $variation_type = trim($_POST["variation_type"]);
    $variation_value = trim($_POST["variation_value"]);

    // Check if variation type or value is empty
    if (empty($variation_type) || empty($variation_value)) {
        $error = "Variation type and value are required.";
    } else {
        // Get the variation ID from the form
        $variation_id = $_POST["variation_id"];

        // Update the variation in the database
        $sql = "UPDATE items_variations SET variation_type = '$variation_type', variation_value = '$variation_value' WHERE variation_id = $variation_id";

        if (mysqli_query($conn, $sql)) {
            // Set a success message
            $_SESSION['status'] = "Variation Updated!";
            $_SESSION['status_code'] = "success";
            header("Location: ../../categories.php");
            exit();
        } else {
            $error = "Error updating variation: " . mysqli_error($conn);
        }
    }

    // Close connection
    mysqli_close($conn);
}
?>
