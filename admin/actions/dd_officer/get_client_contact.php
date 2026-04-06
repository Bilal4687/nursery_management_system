<?php
require '../../../config/database.php'; 




if (isset($_POST['client_id'])) {
    $client_id = $_POST['client_id'];
    $query = "SELECT Phone FROM clients WHERE client_id = $client_id";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo $row['Phone'];
    } else {
        echo "Contact Number not found";
    }
} else {
    echo "Invalid request";
}

mysqli_close($conn);






?>