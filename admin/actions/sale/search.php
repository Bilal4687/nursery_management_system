<?php
require '../../../config/database.php'; // Include your database connection here
// Get the search term from the AJAX request
$searchTerm = $_GET['query'];

// Perform a database query to search for results (Replace with your query)
$sql = "SELECT job_title FROM jobs WHERE job_title LIKE '%" . $searchTerm . "%'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $results = array();

    // Fetch and store the search results
    while ($row = $result->fetch_assoc()) {
        $results[] = $row['job_title'];
    }

    // Return the results as JSON
    echo json_encode($results);
} else {
    // No results found
    echo json_encode([]);
}

// Close the database connection
$conn->close();
?>