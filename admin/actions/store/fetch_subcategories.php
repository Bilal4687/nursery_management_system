<?php
require_once '../../../config/database.php'; // Include your database connection here

// Retrieve parent category ID from the AJAX request
if (isset($_POST['parent_category_id'])) {
    $parentCategoryId = $_POST['parent_category_id'];

    // Fetch subcategories for the selected parent category from the database
    $sql = "SELECT * FROM items_categories WHERE parent_category_id = $parentCategoryId";
    $result = $conn->query($sql);

    // Check if there are any rows returned
    if ($result->num_rows > 0) {
        // Output subcategories dynamically as HTML markup
        while ($row = $result->fetch_assoc()) {
            echo "<option value='" . $row['category_id'] . "'>" . $row['category_name'] . "</option>";
        }
    } else {
        echo "<option value='' selected>No Subcategory available</option>";
    }
} else {
    echo "<option value='' selected>No Parent Category selected</option>";
}

// Close database connection
$conn->close();
?>
