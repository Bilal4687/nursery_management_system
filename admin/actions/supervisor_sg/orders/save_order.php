<?php
// Include your database connection file
require_once '../../../../config/database.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data with conditional null values
    $customer_name = isset($_POST['name']) ? $_POST['name'] : 'Buffer Order';
    $customer_mobile = isset($_POST['mobile']) ? $_POST['mobile'] : '0000000000000';
    $customer_address = isset($_POST['address']) ? $_POST['address'] : '0000000000000';
    $order_date = isset($_POST['OrderDate']) ? $_POST['OrderDate'] : '0000000000000';
    $delivery_date = isset($_POST['DeliveryDate']) ? $_POST['DeliveryDate'] : null;
    $sowing_date = isset($_POST['sowing_date']) ? $_POST['sowing_date'] : null;
    $total_amount = isset($_POST['TotalAmount']) ? $_POST['TotalAmount'] : '0000000000000';
    $advance_payment = isset($_POST['AdvancePayment']) ? $_POST['AdvancePayment'] : '0000000000000';
    $PaymentMode = isset($_POST['PaymentMode']) ? $_POST['PaymentMode'] : '0000000000000';
    $UTRNo = isset($_POST['UTRNo']) ? $_POST['UTRNo'] : '0000000000000';
    $cheque_no = isset($_POST['chequeNo']) ? $_POST['chequeNo'] : '0000000000000';
    $transport_charges = isset($_POST['transport_charges']) ? $_POST['transport_charges'] : '0000000000000';
    $balance = isset($_POST['Balance']) ? $_POST['Balance'] : '0000000000000';
    $delivery_mode = isset($_POST['delivery_mode']) ? $_POST['delivery_mode'] : '0000000000000'; // New field for delivery mode
    $created_date = date('Y-m-d H:i:s');

    // Insert into the orders table
    $insert_order_query = "INSERT INTO orders (customer_name, customer_mobile, customer_address, order_date, delivery_date, sowing_date, transport_charges, total_amount, advance_payment, payment_mode, UTRNo, cheque_no, balance, delivery_mode, created_date) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_order_query);
    $stmt->bind_param(
        "sssssssssssssss", 
        $customer_name, $customer_mobile, $customer_address, 
        $order_date, $delivery_date, $sowing_date, 
        $transport_charges, $total_amount, $advance_payment, 
        $PaymentMode, $UTRNo, $cheque_no, 
        $balance, $delivery_mode, $created_date
    );

    if ($stmt->execute()) {
        // Get the inserted order ID
        $order_id = $stmt->insert_id;

        // Insert into the order_items table
        $item_id = isset($_POST['item_name']) ? $_POST['item_name'] : null;
        $quantity = isset($_POST['PlantsQty']) ? $_POST['PlantsQty'] : null;
        $price = isset($_POST['Price']) ? $_POST['Price'] : null;
        $insert_order_item_query = "INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmt_item = $conn->prepare($insert_order_item_query);
        $stmt_item->bind_param("iiid", $order_id, $item_id, $quantity, $price);

        if ($stmt_item->execute()) {
            // Order and order_items inserted successfully
            $_SESSION['status'] = "Order placed successfully!";
            $_SESSION['status_code'] = "success";
            header("Location: ../../orders.php");
        } else {
            // Failed to insert into order_items table
            echo "Failed to place order. Please try again.";
        }
    } else {
        // Failed to insert into orders table
        echo "Failed to place order. Please try again.";
    }

    // Close the prepared statements and database connection
    $stmt_item->close();
    $stmt->close();
    $conn->close();
} else {
    // If the form is not submitted
    echo "Invalid request method!";
}
?>
