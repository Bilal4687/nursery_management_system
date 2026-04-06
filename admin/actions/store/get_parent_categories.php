<?php
require '../../../config/database.php'; // Include your database connection here

// Output empty option for default selection
echo "<option value='' selected>Select Parent Category</option>";

// Fetch parent categories from the database
$sql = "SELECT * FROM items_categories WHERE parent_category_id = 0";
$result = $conn->query($sql);

// Check if there are any rows returned
if ($result->num_rows > 0) {
    // Output options for parent categories
    while ($row = $result->fetch_assoc()) {
        echo "<option value='" . $row['category_id'] . "'>" . $row['category_name'] . "</option>";
    }
} else {
    echo "<option disabled>No Parent Category available</option>";
}

// Close database connection
$conn->close();
?>
