<?php
// Your database connection code (e.g., require_once('../../../config/database.php');)
require_once '../../../../config/database.php';
// Check if the request contains the necessary data
if (isset($_POST['sortingId'])) {
    // Extract data from the request
    
    $sortingId = $_POST['sortingId'];
    $lotGcsId = $_POST['lotGcsId'];

    // Prepare and execute the SQL query to fetch data based on bed number and lot_gcs_id
    $query = "SELECT ls.sorting_id, ls.lot_status, ls.tray_taken, ls.quality_a, ls.quality_b, ls.wastage, 
                gcs.lot_gcs_id, gcs.lot_no, gcs.tray_qty_temp
                FROM lot_sorting ls 
                LEFT JOIN lot_gcs gcs ON ls.lot_gcs_id = gcs.lot_gcs_id
                WHERE ls.sorting_id = ?";

    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $sortingId);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there is a row fetched
    if ($result->num_rows > 0) {
        // Fetch the data
        $row = $result->fetch_assoc();
            // Fetch worker names
            $worker_query = "SELECT * FROM lot_gcs__worker WHERE sorting_id = ? and phase = 'Sorting'";
            $stmt_worker = $conn->prepare($worker_query);
            $stmt_worker->bind_param("i", $sortingId);
            $stmt_worker->execute();
            $result_worker = $stmt_worker->get_result();
    
            // Store worker names in an array
            $workers = array();
            while ($worker_row = $result_worker->fetch_assoc()) {
    
                $workers[] = array(
                    'worker_name' => $worker_row['worker_name'],
                    'worker_id' => $worker_row['worker_id'],
                    'working_hours' => $worker_row['working_hours'],
                    'phase' => $worker_row['phase']
                );
                
            }
            
        // Combine fetched data with worker and bed information
            $row['workers'] = $workers;
            // Close the worker statement
            $stmt_worker->close();
        // Return the fetched data as JSON response
        header('Content-Type: application/json');
        echo json_encode($row);
    } else {
        // If no records found, return an empty response or handle it accordingly
        echo json_encode(array());
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
} else {
    // If the required data is not provided in the request, return an error response
    echo json_encode(array('error' => 'Missing parameters'));
}

?>
