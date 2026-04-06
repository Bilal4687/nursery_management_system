<?php
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require_once '../../../config/database.php'; // Include your database connection here
    
    // Retrieve form data
    $parent_category_name = $_POST['parent_category_name'];
    
    // Insert into the database
 echo   $sql = "INSERT INTO items_categories (category_name, parent_category_id) VALUES ('$parent_category_name', 0)";
    
    if ($conn->query($sql) === TRUE) {
        // Redirect back to the page with a success message
        $_SESSION['status'] = "New Parent Category Created!";
        $_SESSION['status_code'] = "success";
        header("Location: ../../categories.php");
        exit(); // Add exit() to prevent further execution
        
    } else {
        // Set an error message if the insertion fails
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
        header("Location: ../../categories.php");
        exit(); // Add exit() to prevent further execution
    }
    

} else {
    // If the form is not submitted, redirect back to the page
    header("Location: ../../categories.php");
    exit();
}
?>
