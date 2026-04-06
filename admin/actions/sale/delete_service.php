<?php
require '../../../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $serviceId = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($serviceId > 0) {
        // Delete the service based on $serviceId
        $sql = "DELETE FROM services WHERE service_id = $serviceId";

        if (mysqli_query($conn, $sql)) {
            echo 'success';
        } else {
            echo 'error';
        }
    } else {
        echo 'error';
    }

    // Close the database connection
    mysqli_close($conn);
} else {
    echo 'error';
}
?>