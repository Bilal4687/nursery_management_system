<?php
// Your database connection code goes here
require_once('../../../../config/database.php');

// Check if lot_gcs_id is set in the request
if(isset($_GET['editSortingId'])) {
    $editSortingId = $_GET['editSortingId'];

    // Fetch worker list associated with the specified editSortingId
    $query = "SELECT * FROM lot_gcs__worker WHERE sorting_id = ? and phase = 'Sorting'";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $editSortingId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any workers associated with the editSortingId
    if ($result->num_rows > 0) {
        // Array to store workers
        $workers = array();

        // Fetch and store worker details in the array
        while ($row = $result->fetch_assoc()) {
            $workers[] = array(
                'worker_id' => $row['worker_id'],
                'worker_name' => $row['worker_name'],
                'working_hours' => $row['working_hours']
            );
        }

        // Return workers as JSON response
        echo json_encode($workers);
    } else {
        // If no workers found, return an empty array as JSON response
        echo json_encode(array());
    }

    // Close database connection
    $stmt->close();
} else {
    // If editSortingId is not set in the request
    echo json_encode(array("error" => "editSortingId parameter is missing"));
}
?>
