<?php
// Include your database configuration file
require_once '../../../../config/database.php';

// Check if the shed value is received via POST request
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['shed'])) {
    // Sanitize the shed value
    $shed = $_POST['shed'];
    $supervisor_gcs_id = $_SESSION['user_id'];
    // Check if fetchOnlyDoneLot parameter is received
    // if (isset($_POST['fetchOnlyDoneLot']) && $_POST['fetchOnlyDoneLot'] == 1) {
    //     // Fetch lot numbers along with qty_moved_on_bed for done lots
    //     $query = "SELECT DISTINCT lot_no, qty_moved_on_bed, bed_no, lot_gcs_id FROM lot_gcs WHERE transfered_to_shed = ? AND lot_status = 'Growing Done'";
    // } else {
        // Fetch only lot numbers
       // $query = "SELECT DISTINCT lot_no FROM lot_gcs WHERE transfered_to_shed = ? AND supervisor_gcs_id = $supervisor_gcs_id AND (lot_status = 'Growing In Progress' OR lot_status = 'Caring');";
        //    $query = "SELECT distinct lot_no, im.item_name FROM lot_gcs gcs 
        //                 left JOIN items_master im ON gcs.item_id = im.item_id
        //                  WHERE gcs.transfered_to_shed = ? AND gcs.supervisor_gcs_id = $supervisor_gcs_id AND (gcs.lot_status = 'Growing In Progress' OR gcs.lot_status = 'Caring');";
        
           $query = "SELECT lot_no, im.item_name FROM lot_gcs gcs 
                        left JOIN items_master im ON gcs.item_id = im.item_id
                         WHERE gcs.lot_gcs_id = ? AND (gcs.lot_status = 'Growing In Progress');";
        
    // }

    // Prepare and execute the SQL query to fetch lot numbers based on shed value
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $shed);
    $stmt->execute();
    $result = $stmt->get_result();

    // Store the fetched lot numbers and qty_moved_on_bed in an array
    $lotData = [];
    while ($row = $result->fetch_assoc()) {
        $lotData[] = $row;
    }

    // Close the prepared statement and database connection
    $stmt->close();
    $conn->close();

    // Return the lot data as JSON response
    echo json_encode($lotData);
} else {
    // If the shed value is not received or invalid, return an empty response
    echo json_encode([]);
}
?>
