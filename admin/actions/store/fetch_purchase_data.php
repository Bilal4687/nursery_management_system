<?php
require '../../../config/database.php';


// Fetch purchase data from the database
function fetchPurchaseData($conn) {
    $sql = "SELECT 
                item_name,
                quantity_purchased
            FROM 
                purchase_history
            ORDER BY 
                purchase_id DESC;";
    $result = $conn->query($sql);

    $data = [
        'labels' => [],
        'data' => []
    ];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data['labels'][] = $row['item_name'];
            $data['data'][] = (int)$row['quantity_purchased'];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($data);
}

// Call the function to fetch and output data
fetchPurchaseData($conn);
?>