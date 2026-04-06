<?php
require '../../../config/database.php'; 

if (isset($_POST['requestId']) && isset($_POST['remarks'])) {
    // Sanitize the input
    $request_id = $_POST['requestId'];
    $remarks = $_POST['remarks']; // You may want to sanitize this input as well

    // Prepare and bind the SQL statement
    $sql = "UPDATE request SET remark = ? WHERE request_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("si", $remarks, $request_id);

    // Execute the statement
    if ($stmt->execute()) {

        $_SESSION['status'] = "Remarks updated successfully.";
        $_SESSION['status_code'] = "success";
        header('Location: ../../requests.php');
    } else {
        echo "Error updating remarks: " . $conn->error;
    }

    // Close the statement
    $stmt->close();
}
?>