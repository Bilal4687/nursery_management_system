<?php
// Include your database connection file
require_once '../../../config/database.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get the form data
    $customer_name = $_POST['name'];
    $customer_mobile = $_POST['mobile'];
    $customer_address = $_POST['address'];
    $order_date = $_POST['OrderDate'];
    $delivery_date = $_POST['DeliveryDateToStore'];

    // Format the delivery date
    $delivery_date_from = DateTime::createFromFormat('d-M-Y', explode(' - ', $delivery_date)[0]);
    $delivery_date_to = DateTime::createFromFormat('d-M-Y', explode(' - ', $delivery_date)[1]);
    $delivery_date = $delivery_date_from->format('d-m-Y') . ' - ' . $delivery_date_to->format('d-m-Y');

    $sowing_date = $_POST['sowing_date'];
    $total_amount = $_POST['TotalAmount'];
    $advance_payment = $_POST['AdvancePayment'];
    $PaymentMode = $_POST['PaymentMode'];
    $UTRNo = $_POST['UTRNo'];
    $cheque_no = $_POST['chequeNo'];
    $transport_charges = $_POST['transport_charges'];
    $balance = $_POST['Balance'];
    $delivery_mode = $_POST['delivery_mode']; // New field for delivery mode
    $created_date = date('Y-m-d H:i:s');
    $quantity = $_POST['PlantsQty'];
    $price = $_POST['Price'];
    $item_id = $_POST['item_name'];

    // Fetch the item_name from the items_master table
    $sqlGetItemName = "SELECT item_name FROM items_master WHERE item_id = ?";
    $stmt_item_name = $conn->prepare($sqlGetItemName);
    $stmt_item_name->bind_param("i", $item_id);
    $stmt_item_name->execute();
    $stmt_item_name->bind_result($item_name);
    $stmt_item_name->fetch();
    $stmt_item_name->close();

    // Case 1: Customer is NOT 'Buffer Order'
    if ($customer_name !== 'Buffer Order') {
        // Buffer Order Check Logic
        $sql_buffer_check = "SELECT o.order_id, oi.quantity, os.lot_sg_id 
            FROM orders o 
            JOIN order_items oi ON o.order_id = oi.order_id 
            LEFT JOIN order_stock_mapping os ON o.order_id = os.order_id
            WHERE o.customer_name = 'Buffer Order' 
            AND oi.item_name = ? 
            AND o.delivery_date = ? 
            LIMIT 1";

        $stmt_buffer_check = $conn->prepare($sql_buffer_check);
        $stmt_buffer_check->bind_param("ss", $item_name, $delivery_date);
        $stmt_buffer_check->execute();
        $stmt_buffer_check->bind_result($buffer_order_id, $buffer_qty, $lot_sg_id);
        $stmt_buffer_check->fetch();
        $stmt_buffer_check->close();

        if ($buffer_qty !== null && $buffer_qty >= $quantity) {
            // Use the buffer order to fulfill this order
            $new_buffer_qty = $buffer_qty - $quantity;
            $update_buffer_sql = "UPDATE order_items SET quantity = ? WHERE order_id = ?";
            $stmt_update_buffer = $conn->prepare($update_buffer_sql);
            $stmt_update_buffer->bind_param("ii", $new_buffer_qty, $buffer_order_id);
            $stmt_update_buffer->execute();
            $stmt_update_buffer->close();

            


            // Fetch request_id and lot_sg_id from order_stock_mapping based on buffer_order_id
            $sql_fetch_order_stock_mapping = "SELECT request_id, lot_sg_id FROM order_stock_mapping WHERE order_id = ? ORDER BY request_id DESC LIMIT 1";
            $stmt_order_stock_mapping = $conn->prepare($sql_fetch_order_stock_mapping);
            $stmt_order_stock_mapping->bind_param("i", $buffer_order_id);
            $stmt_order_stock_mapping->execute();
            $stmt_order_stock_mapping->bind_result($request_id, $fetched_lot_sg_id);
            $stmt_order_stock_mapping->fetch();
            $stmt_order_stock_mapping->close();

            if (!$request_id) {
                $request_id = NULL; // If request_id is not found, set it to NULL
            }
            if (!$lot_sg_id) {
                $lot_sg_id = $fetched_lot_sg_id; // Use the fetched lot_sg_id if not available
            }

            $flag = 1;
            $new_status = 'New Order';
            $is_today_delivered = 1;

            // Insert order into orders table
            $insert_order_query = "INSERT INTO orders (customer_name, customer_mobile, customer_address, order_date, delivery_date, sowing_date, transport_charges, total_amount, advance_payment, payment_mode, UTRNo, cheque_no, balance, delivery_mode, flag, created_date, order_status, is_today_delivered) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($insert_order_query);
            $stmt->bind_param("ssssssssssssssissi", $customer_name, $customer_mobile, $customer_address, $order_date, $delivery_date, $sowing_date, $transport_charges, $total_amount, $advance_payment, $PaymentMode, $UTRNo, $cheque_no, $balance, $delivery_mode, $flag, $created_date, $new_status, $is_today_delivered);

            if ($stmt->execute()) {
                $order_id = $stmt->insert_id;

                // Insert order items
                $insert_order_item_query = "INSERT INTO order_items (order_id, item_id, item_name, quantity, price) VALUES (?, ?, ?, ?, ?)";
                $stmt_item = $conn->prepare($insert_order_item_query);
                $stmt_item->bind_param("iisid", $order_id, $item_id, $item_name, $quantity, $price);

                if ($stmt_item->execute()) {
                    // Insert into order_stock_mapping table with fetched request_id and lot_sg_id
                    $insert_order_stock_query = "INSERT INTO order_stock_mapping (order_id, request_id, lot_sg_id) VALUES (?, ?, ?)";
                    $stmt_order_stock = $conn->prepare($insert_order_stock_query);
                    $stmt_order_stock->bind_param("iii", $order_id, $request_id, $lot_sg_id);
                    $stmt_order_stock->execute();
                    $stmt_order_stock->close();

                    $_SESSION['status'] = "Order placed successfully!";
                    $_SESSION['status_code'] = "success";
                    header("Location: ../../sale_orders.php");
                    exit();
                } else {
                    echo "Failed to place order. Please try again.";
                }

                $stmt_item->close();
            } else {
                echo "Failed to place order. Please try again.";
            }

            $stmt->close();
        } else {
            // If buffer quantity is not enough, proceed with regular order placement
            placeNormalOrder($conn, $customer_name, $customer_mobile, $customer_address, $order_date, $delivery_date, $sowing_date, $transport_charges, $total_amount, $advance_payment, $PaymentMode, $UTRNo, $cheque_no, $balance, $delivery_mode, $created_date, $item_id, $item_name, $quantity, $price);
        }
    }
    // Case 2: Customer is 'Buffer Order'
    else {
        // Place a normal order since it's a buffer order
        placeNormalOrder($conn, $customer_name, $customer_mobile, $customer_address, $order_date, $delivery_date, $sowing_date, $transport_charges, $total_amount, $advance_payment, $PaymentMode, $UTRNo, $cheque_no, $balance, $delivery_mode, $created_date, $item_id, $item_name, $quantity, $price);
    }

    $conn->close();
} else {
    echo "Invalid request method!";
}

// Function to place a normal order
function placeNormalOrder($conn, $customer_name, $customer_mobile, $customer_address, $order_date, $delivery_date, $sowing_date, $transport_charges, $total_amount, $advance_payment, $PaymentMode, $UTRNo, $cheque_no, $balance, $delivery_mode, $created_date, $item_id, $item_name, $quantity, $price)
{
    // Insert into the orders table
    $insert_order_query = "INSERT INTO orders (customer_name, customer_mobile, customer_address, order_date, delivery_date, sowing_date, transport_charges, total_amount, advance_payment, payment_mode, UTRNo, cheque_no, balance, delivery_mode, created_date) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insert_order_query);
    $stmt->bind_param("sssssssssssssss", $customer_name, $customer_mobile, $customer_address, $order_date, $delivery_date, $sowing_date, $transport_charges, $total_amount, $advance_payment, $PaymentMode, $UTRNo, $cheque_no, $balance, $delivery_mode, $created_date);

    if ($stmt->execute()) {
        $order_id = $stmt->insert_id;

        // Insert into the order_items table
        $insert_order_item_query = "INSERT INTO order_items (order_id, item_id, item_name, quantity, price) VALUES (?, ?, ?, ?, ?)";
        $stmt_item = $conn->prepare($insert_order_item_query);
        $stmt_item->bind_param("iisid", $order_id, $item_id, $item_name, $quantity, $price);
        if ($stmt_item->execute()) {
            $_SESSION['status'] = "Order placed successfully!";
            $_SESSION['status_code'] = "success";
            header("Location: ../../sale_orders.php");
            exit();
        } else {
            echo "Failed to place order. Please try again.";
        }
        $stmt_item->close();
    }

    $stmt->close();
}
?>
