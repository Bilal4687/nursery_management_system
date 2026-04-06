<?php
require '../../../config/database.php'; // Include your database connection here

// Check if variationType is provided
if (isset($_GET['variationType'])) {
    $variationType = $_GET['variationType'];

    // Query to fetch variation values for the selected variation type
    $query = "SELECT variation_id, variation_value FROM items_variations WHERE variation_type = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 's', $variationType); // 's' for string type
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    // Check if query executed successfully
    if ($result) {
        $variationValues = array();
        // Fetch associative array
        while ($row = mysqli_fetch_assoc($result)) {
            $variationValues[] = $row;
        }
        // Return JSON response
        echo json_encode($variationValues);
    } else {
        // Error handling
        echo json_encode(array('error' => 'Failed to fetch variation values'));
    }

    // Close statement
    mysqli_stmt_close($stmt);
} else {
    // Error handling if variationType is not provided
    echo json_encode(array('error' => 'Variation Type not provided'));
}

// Close database connection
mysqli_close($conn);
?>
