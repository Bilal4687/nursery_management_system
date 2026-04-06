<?php

require_once '../../../../config/database.php';

if (isset($_POST['sorting_id'], $_POST['new_status'])) {

    $sortingId = $_POST['sorting_id'];
    $newStatus = $_POST['new_status'];

    // Check if quality_a, quality_b, and wastage are NULL for the given sorting_id
    $sql_check = "SELECT quality_a, quality_b, wastage FROM lot_sorting WHERE sorting_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("i", $sortingId);
    $stmt_check->execute();
    $stmt_check->store_result();

    // If any of the values are NULL, display Swal alert and exit
    if ($stmt_check->num_rows > 0) {
        $stmt_check->bind_result($qualityA, $qualityB, $wastage);
        $stmt_check->fetch();
        if ($qualityA === null || $qualityB === null || $wastage === null) {
            echo "false";
            exit; // Stop further execution
        }
    } else {
        echo "Invalid sorting ID.";
        exit; // Stop further execution
    }

    // Prepare the SQL statement
    $sql = "UPDATE lot_sorting SET lot_status = ? WHERE sorting_id = ?";
    $sql_copy = "UPDATE lot_sorting__copy SET lot_status = ? WHERE sorting_id = ?";

    // Prepare and bind parameters
    $stmt = $conn->prepare($sql);
    $stmt_copy = $conn->prepare($sql_copy);
    $stmt->bind_param("si", $newStatus, $sortingId);
    $stmt_copy->bind_param("si", $newStatus, $sortingId);

    // Execute the statement
    if ($stmt->execute() && $stmt_copy->execute()) {
        echo "Status updated successfully...";
    } else {
        echo "Error updating status: " . $conn->error;
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
} else {
    echo "Sorting ID and new status not provided.";
}

?>
