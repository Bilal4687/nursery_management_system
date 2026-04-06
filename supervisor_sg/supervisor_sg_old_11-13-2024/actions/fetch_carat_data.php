<?php
// Set the content type to JSON
header('Content-Type: application/json');

// Get the search term from the AJAX request
$searchTerm = isset($_GET['searchTerm']) ? $_GET['searchTerm'] : '';

// Initialize an array to hold the carat options
$options = [];

// Define the range for BL and GL carats
$blPrefix = "BL";
$glPrefix = "GL";
$maxValue = 5; // Maximum value for carats

// Generate BL carat values
for ($i = 1; $i <= $maxValue; $i++) {
    $caratValue = $blPrefix . str_pad($i, 2, "0", STR_PAD_LEFT); // BL01, BL02, etc.
    if (stripos($caratValue, $searchTerm) !== false) { // Check if it contains the search term
        $options[] = [
            'id' => $caratValue,
            'text' => $caratValue,
        ];
    }
}

// Generate GL carat values
for ($i = 1; $i <= $maxValue; $i++) {
    $caratValue = $glPrefix . str_pad($i, 2, "0", STR_PAD_LEFT); // GL01, GL02, etc.
    if (stripos($caratValue, $searchTerm) !== false) { // Check if it contains the search term
        $options[] = [
            'id' => $caratValue,
            'text' => $caratValue,
        ];
    }
}

// Return the options as a JSON response
echo json_encode($options);
?>
