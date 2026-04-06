<?php
require '../../../config/database.php'; // Include your database connection here


// Query to fetch variation types
$query = "SELECT variation_id, variation_type FROM items_variations GROUP BY variation_type";
$result = mysqli_query($conn, $query);

// Check if query executed successfully
if ($result) {
    $variationTypes = array();
    // Fetch associative array
    while ($row = mysqli_fetch_assoc($result)) {
        $variationTypes[] = $row;
    }
    // Return JSON response
    echo json_encode($variationTypes);
} else {
    // Error handling
    echo json_encode(array('error' => 'Failed to fetch variation types'));
}

// Close database connection
mysqli_close($conn);
?>