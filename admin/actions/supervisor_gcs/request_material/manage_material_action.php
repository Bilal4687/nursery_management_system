<?php
require_once('../../../../config/database.php');

// Check if the supervisor user ID is available in the session
if (isset($_POST['id'])) {
    $supervisorUserId = $_SESSION['user_id'];
    $material_id = $_POST['id'];
    
    // Prepare and execute the SQL query to fetch records associated with the supervisor user ID

    $query = "SELECT rq.request_id, rq.created_at, rq.shed, rq.request_for, rq.quantity_requested, rq.item_remaining, rq.item_used, rq.item_returned, rq.item_id, rq.request_status,
                    im.item_id, im.item_name, im.variation_id, iv.variation_id, iv.variation_value, iv.variation_type 
                FROM request rq
                JOIN items_master im ON rq.item_id = im.item_id
                JOIN items_variations iv ON im.variation_id = iv.variation_id
                WHERE 
                -- supervisor_user_id = ? AND 
                request_id = ?
                ";


    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $material_id);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if there are any rows fetched
    if ($result->num_rows > 0) {
        $materialDetail = array();
        // Loop through each row and add it to the $materialDetail array
        while ($row = $result->fetch_assoc()) {
            $materialDetail[] = $row;
        }
        $stmt->close();

         // Now fetch lot numbers associated with the request from request__item_used table
         $query = "SELECT lot_no FROM request__item_used WHERE request_id = ?";
         $stmt = $conn->prepare($query);
         $stmt->bind_param("i", $material_id);
         $stmt->execute();
         $lotNumbers = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
         
         // Add lot numbers to the material detail array
         $materialDetail[0]['lot_numbers'] = $lotNumbers;    





        // Return the fetched child categories as a JSON response
        header('Content-Type: application/json');
        echo json_encode($materialDetail);
        exit;
    } else {
        // If no records found, display a message or handle it accordingly
        echo "No records found for the supervisor user ID: $supervisorUserId";
    }

    // Close the prepared statement
    $stmt->close();
} else {
    // If the supervisor user ID is not available in the session, display an error message or handle it accordingly
    echo "Supervisor user ID not found in the session.";
}


?>