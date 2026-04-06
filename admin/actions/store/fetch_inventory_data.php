<?php

require '../../../config/database.php';

// Fetch inventory data from the database
function fetchInventoryData($conn) {
    $sql = "SELECT 
                item_name,
                quantity_in_stock
            FROM 
                items_master
            ORDER BY 
                item_id DESC;";
    $result = $conn->query($sql);

    $data = [
        'labels' => [],
        'data' => []
    ];

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data['labels'][] = $row['item_name'];
            $data['data'][] = (int)$row['quantity_in_stock'];
        }
    }

    header('Content-Type: application/json');
    echo json_encode($data);
}

// Call the function to fetch and output data
fetchInventoryData($conn);
