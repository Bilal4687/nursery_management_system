<?php
require '../../../config/database.php'; 

// Query to fetch the count of pending requests
$sql = "SELECT COUNT(*) AS request_count FROM request WHERE request_status = 'Demand Pending' OR request_status = 'Return Pending'";
$result = $conn->query($sql);

if ($result) {
    // Fetch the count from the result
    $row = $result->fetch_assoc();
    
    // Return the count as JSON
    echo json_encode(['request_count' => $row['request_count']]);
} else {
    // Return an error message if the query fails
    echo json_encode(['error' => 'Failed to fetch request count']);
}






