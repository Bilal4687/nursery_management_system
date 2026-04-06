<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../../../config/database.php'; // Include your database connection here
    
    // Retrieve form data
    $category_name = $_POST['category_name'];
    $parent_category_id = $_POST['parent_category_id'];
    
    // Insert into the database
    $sql = "INSERT INTO items_categories (category_name, parent_category_id) VALUES ('$category_name', '$parent_category_id')";
    
    if ($conn->query($sql) === TRUE) {
          // Set a success message
          $_SESSION['status'] = "New Category Csreated!";
          $_SESSION['status_code'] = "success";
          header("Location: ../../categories.php");

      } else {
          // Set an error message if the insertion fails
          $_SESSION['status'] = "Error: " . mysqli_error($conn);
          $_SESSION['status_code'] = "error";
          header("Location: ../../categories.php");

      }
    
    // Close database connection
    $conn->close();
} else {
    // If the form is not submitted, redirect back to the page
    header("Location: ../../categories.php");
    exit();
}
?>
