<?php
require '../../../config/database.php'; // Include your database connection here

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Prepare and sanitize form inputs
    $itemName = mysqli_real_escape_string($conn, $_POST['item_name']);
    $itemCode = mysqli_real_escape_string($conn, $_POST['item_code']);
    $subCategory = mysqli_real_escape_string($conn, $_POST['sub_category']);
    $variationValue = mysqli_real_escape_string($conn, $_POST['variation_value']);
    $quantityInStock = mysqli_real_escape_string($conn, $_POST['quantity_in_stock']);
    $purchaseDate = mysqli_real_escape_string($conn, $_POST['purchase_date']);
    $dateOfManufacture = mysqli_real_escape_string($conn, $_POST['date_of_manufacture']);
    $expiryDate = mysqli_real_escape_string($conn, $_POST['expiry_date']);
    $invoiceNumber = isset($_POST['invoice_number']) ? mysqli_real_escape_string($conn, $_POST['invoice_number']) : NULL; // New field, made optional

    // Check if file is uploaded
    if (!empty($_FILES["attachment"]["name"])) {
        // File upload handling
        $targetDirectory = "../../../assets/uploads/"; // Update the file path as needed

        $attachmentName = $_FILES["attachment"]["name"];
        $targetFilePath = $targetDirectory . $attachmentName;
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION);

        // Validate file type
        if (!in_array($fileType, array('pdf', 'jpg', 'jpeg', 'png'))) {
            $_SESSION['status'] = "Invalid file format. Only PDF, JPG, JPEG, PNG files are allowed.";
            $_SESSION['status_code'] = "error";
            header("Location: ../../inward.php");
            exit();
        }

        // Move uploaded file to target directory
        if (!move_uploaded_file($_FILES["attachment"]["tmp_name"], $targetFilePath)) {
            $_SESSION['status'] = "Error uploading file.";
            $_SESSION['status_code'] = "error";
            header("Location: ../../inward.php");
            exit();
        }
    } else {
        // Set attachment name to NULL when no file is uploaded
        $attachmentName = NULL;
    }

    // Check if the item already exists in items_master
    $existingItemQuery = "SELECT item_id, quantity_in_stock FROM items_master WHERE item_code = '$itemCode' AND category_id = '$subCategory' AND variation_id = '$variationValue'";
    $existingItemResult = mysqli_query($conn, $existingItemQuery);

    if (mysqli_num_rows($existingItemResult) > 0) {
        // Item already exists, update quantity_in_stock and dates
        $existingItemData = mysqli_fetch_assoc($existingItemResult);
        $itemId = $existingItemData['item_id'];
        $newQuantity = $existingItemData['quantity_in_stock'] + $quantityInStock;

        $updateQuery = "UPDATE items_master SET quantity_in_stock = '$newQuantity', date_of_manufacture = '$dateOfManufacture', expiry_date = '$expiryDate' WHERE item_id = '$itemId'";
        mysqli_query($conn, $updateQuery);
    } else {
        // Item doesn't exist, insert into items_master
        $insertItemQuery = "INSERT INTO items_master (item_name, item_code, category_id, variation_id, quantity_in_stock, date_of_manufacture, expiry_date) 
                            VALUES ('$itemName', '$itemCode', '$subCategory', '$variationValue', '$quantityInStock', '$dateOfManufacture', '$expiryDate')";
        mysqli_query($conn, $insertItemQuery);
    }

    // Insert purchase record into database
    $insertPurchaseQuery = "INSERT INTO purchase_history (item_name, item_code, category_id, variation_id, quantity_purchased, purchase_date, date_of_manufacture, expiry_date, attachment, invoice_number) 
                            VALUES ('$itemName', '$itemCode', '$subCategory', '$variationValue', '$quantityInStock', '$purchaseDate', '$dateOfManufacture', '$expiryDate', ";

    if ($attachmentName !== NULL) {
        $insertPurchaseQuery .= "'$attachmentName', ";
    } else {
        $insertPurchaseQuery .= "NULL, ";
    }

    if ($invoiceNumber !== NULL) {
        $insertPurchaseQuery .= "'$invoiceNumber')";
    } else {
        $insertPurchaseQuery .= "NULL)";
    }

    if (mysqli_query($conn, $insertPurchaseQuery)) {
        $_SESSION['status'] = "Inward item saved successfully.";
        $_SESSION['status_code'] = "success";
    } else {
        $_SESSION['status'] = "Error: " . mysqli_error($conn);
        $_SESSION['status_code'] = "error";
    }

    // Redirect to the inward page
    header("Location: ../../inward.php");
    exit();
} else {
    // Redirect to the inward page if accessed directly without form submission
    header("Location: ../../inward.php");
    exit();
}
?>
