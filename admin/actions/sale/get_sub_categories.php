<?php
require '../../../config/database.php'; // Include your database connection here


// Check if parent category ID is provided
if(isset($_POST['parent_category_id'])) {
    $parentCategoryId = $_POST['parent_category_id'];

    // Fetch sub-categories for the selected parent category from the database
    $sql = "SELECT * FROM items_categories WHERE parent_category_id = $parentCategoryId";
    $result = $conn->query($sql);

    // Check if there are any rows returned
    if ($result->num_rows > 0) {
        // Output options for sub-categories
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['category_id'] . "'>" . $row['category_name'] . "</option>";
        }
    } else {
        echo "<option disabled selected>No Sub Category available</option>";
    }
} else {
    echo "<option disabled selected>Please select a Parent Category first</option>";
}

// Close database connection
$conn->close();
