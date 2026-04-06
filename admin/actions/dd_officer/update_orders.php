<?php
// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Include your database connection file
    include_once "../../../config/database.php";

    // Check if the connection is valid
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Validate and sanitize inputs
    $order_id = $_POST['order_id'] ?? '';
    $lot_nos = isset($_POST['lot_no']) ? $_POST['lot_no'] : [];
    $total_alloted_trays = $_POST['total_alloted_trays'] ?? '';
    $sum_quality_a = isset($_POST['sum_quality_a']) ? $_POST['sum_quality_a'] : [];
    $sum_quality_b = isset($_POST['sum_quality_b']) ? $_POST['sum_quality_b'] : [];
    $totalsum = $_POST['totalsum'] ?? []; // Updated to use totalsum[]
    $lot_sale = $_POST['lot_sale'] ?? []; // Updated to use lot_sale[]
    $sorting_ids = isset($_POST['sorting_ids']) ? $_POST['sorting_ids'] : [];

    // Check if required fields are not empty
    if (empty($order_id) || empty($lot_nos) || empty($total_alloted_trays) || empty($totalsum) || empty($lot_sale) || empty($sorting_ids)) {
        echo "Error: Required form fields are missing.";
        exit();
    }

    // Check if total_alloted_trays is greater than 0
    if ($total_alloted_trays <= 0) {
        echo "Error: Total alloted trays should be greater than 0.";
        exit();
    }

    // Initialize an array to store lot numbers that have changes above zero
    $changed_lot_nos = [];

    // Loop through each lot number to check if its corresponding input has changed
    foreach ($lot_nos as $key => $lot_no) {
        $lot_sale_val = $lot_sale[$key] ?? 0;
        // Check if lot_sale value is above zero
        if ($lot_sale_val > 0) {
            // Add the lot number to the changed_lot_nos array
            $changed_lot_nos[] = $lot_no;
        }
    }

    // Convert array of changed lot numbers to comma-separated string
    $lot_nos_csv = implode(',', array_unique($changed_lot_nos));
    // Convert array of sorting_ids to comma-separated string
    $sorting_ids_csv = implode(',', array_unique($sorting_ids));


    // Update existing records in lot_sorting table
    $updateSql = "UPDATE lot_sorting SET sorttrays = IF(sorttrays IS NULL, ?, sorttrays), avail = ?, quality_a = ?, quality_b = ?, lot_status = ? WHERE sorting_id = ?";
    $updateStmt = $conn->prepare($updateSql);

    // Check if the prepared statement was created successfully
    if (!$updateStmt) {
        echo "Error preparing update statement: " . $conn->error;
        exit();
    }

    // Loop through each lot number to update its data
    foreach ($lot_nos as $key => $lot_no) {
        $totalsum_val = $totalsum[$key] ?? 0;
        $lot_sale_val = $lot_sale[$key] ?? 0;

        // Calculate quality_a and quality_b based on new values
        $sum_quality_a_int = intval($sum_quality_a[$key]);
        $sum_quality_b_int = intval($sum_quality_b[$key]);


        // Check if quality_a + quality_b equals lot_sale_val, then set quality_a and quality_b to 0
        if ($sum_quality_a_int + $sum_quality_b_int == $lot_sale_val) {
            $quality_a = 0;
            $quality_b = 0;
        } else {
            $quality_a = $sum_quality_a_int - intval($lot_sale_val);
            $quality_b = $sum_quality_b_int - 0; // Adjust this based on your specific logic
        }

        $sorttrays = $sum_quality_a[$key] . "," . $sum_quality_b[$key]; // Calculate sorttrays based on sum_quality_a and sum_quality_b arrays
        $avail = ($quality_a == 0 && $quality_b == 0) ? 'No' : 'Yes';
        $lot_status = ($quality_a == 0 && $quality_b == 0) ? 'Delivered' : 'Ready To Dispatch';

        $sorting_id = $sorting_ids[$key]; // Assuming you have sorting_id in your form

        // Bind parameters and execute the update statement
        $updateStmt->bind_param("ssissi", $sorttrays, $avail, $quality_a, $quality_b, $lot_status, $sorting_id);
        $updateStmt->execute();

        // Check for errors after execution
        if ($updateStmt->error) {
            echo "Error updating data: " . $updateStmt->error;
            exit();
        }
    }

    // Close the update statement
    $updateStmt->close();
    // SQL insert query to include sorting_ids
    // SQL insert query to include sorting_ids
    $insertSql = "INSERT INTO delivery (order_id, lot_nos, total_alloted_trays, sorting_ids, delivery_status) VALUES (?, ?, ?, ?, 'Pending')";

    // Prepare the insert SQL statement
    $insertStmt = $conn->prepare($insertSql);

    // Check if the prepared statement was created successfully
    if (!$insertStmt) {
        echo "Error preparing insert statement: " . $conn->error;
        exit();
    }
    // Bind parameters and execute the insert statement
    $insertStmt->bind_param("isss", $order_id, $lot_nos_csv, $total_alloted_trays, $sorting_ids_csv);
    $insertStmt->execute();

    // Check if the insert was successful
    if ($insertStmt->affected_rows > 0) {
        // Insert successful
        // Update order status to "Dispatched" in the orders table
        $updateOrderSql = "UPDATE orders SET order_status = 'Dispatched' WHERE order_id = ?";
        $updateOrderStmt = $conn->prepare($updateOrderSql);

        // Check if the prepared statement was created successfully
        if (!$updateOrderStmt) {
            echo "Error preparing update statement for order status: " . $conn->error;
            exit();
        }

        // Bind parameters and execute the update statement
        $updateOrderStmt->bind_param("i", $order_id);
        $updateOrderStmt->execute();

        // Check if the update was successful
        if ($updateOrderStmt->affected_rows > 0) {
            // Update successful
            header("Location: ../../dd_officer_orders.php");
            exit();
        } else {
            // Update failed
            echo "Error updating order status: " . $updateOrderStmt->error;
        }

        // Close the update order statement
        $updateOrderStmt->close();
    } else {
        // Insert failed
        echo "Error inserting order: " . $insertStmt->error;
    }

    // Close the insert statement
    $insertStmt->close();
    $conn->close();
} else {
    // Redirect or handle the case where the form was not submitted
    echo "Form submission error.";
}
