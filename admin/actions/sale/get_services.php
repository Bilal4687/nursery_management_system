<?php
require '../../../config/database.php'; // Include your database connection here

$category = $_POST['category'];

 $query = "SELECT service_name FROM services WHERE Service_Category = '$category'";
$result = mysqli_query($conn, $query);

$services = array();

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $services[] = $row;
    }
}

echo json_encode($services);
?>