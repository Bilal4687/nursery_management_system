<?php

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include database connection file
    require '../../../config/database.php';

    // Validate input
    $variation_type = trim($_POST["variation_type"]);
    $variation_value = trim($_POST["variation_value"]);

    // Check if variation type and value are not empty
    if (empty($variation_type) || empty($variation_value)) {
        $_SESSION['status'] = "Variation type and value are required.";
        $_SESSION['status_code'] = "error";
    } else {
        // Escape variables to protect against SQL injection
        $variation_type = mysqli_real_escape_string($conn, $variation_type);
        $variation_value = mysqli_real_escape_string($conn, $variation_value);

        // Insert variation into the database
        $sql = "INSERT INTO items_variations (variation_type, variation_value) VALUES ('$variation_type', '$variation_value')";
        if (mysqli_query($conn, $sql)) {
            $_SESSION['status'] = "Variation added successfully.";
            $_SESSION['status_code'] = "success";
        } else {
            $_SESSION['status'] = "Error adding variation: " . mysqli_error($conn);
            $_SESSION['status_code'] = "error";
        }
    }

    // Close connection
    mysqli_close($conn);

    // Redirect back to the page where the user came from
    header("Location: ../../categories.php");
    exit();
}
