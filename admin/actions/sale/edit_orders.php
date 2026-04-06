    <?php
    require '../../../config/database.php';

    // Check if the form is submitted
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        // Retrieve form data
        $order_id = $_POST['order_id'] ?? '';
        $customer_name = $_POST['name'] ?? '';
        $customer_mobile = $_POST['mobile'] ?? '';
        $customer_address = $_POST['address'] ?? '';
        $order_date = $_POST['OrderDate'];
        $sowing_date = $_POST['sowing_date'];
        $delivery_date = $_POST['delivery_dateToStore'] ?? '';

        // Format the delivery date
        $delivery_date_from = DateTime::createFromFormat('d-M-Y', explode(' - ', $delivery_date)[0]);
        $delivery_date_to = DateTime::createFromFormat('d-M-Y', explode(' - ', $delivery_date)[1]);
        $delivery_date = $delivery_date_from->format('d-m-Y') . ' - ' . $delivery_date_to->format('d-m-Y');

        $plants_quantity = $_POST['PlantsQty'] ?? '';
        $total_amount = $_POST['TotalAmount'] ?? '';
        $advance_payment = $_POST['AdvancePayment'] ?? '';
        $balance = $_POST['Balance'] ?? '';
        $item_id = $_POST['item_name'];
        $order_status = $_POST['order_status'];
        $payment_mode = $_POST['PaymentMode'] ?? '';
        $utr_no = $_POST['UTRNo'] ?? '';
        $cheque_no = $_POST['chequeNo'] ?? '';
        $delivery_mode = $_POST['delivery_mode'];
        $Price_to_display = $_POST['Price_to_display'];
        $transport_charges = $_POST['transport_charges'];



        // Logic to clear UTR and Cheque No based on payment mode
        if ($payment_mode == "UPI") {
            $cheque_no = "";
        } else if ($payment_mode == "Cheque" || $payment_mode == "NetBanking") {
            $utr_no = "";
        } else {
            $utr_no = "";
            $cheque_no = "";
        }



        // Check if order has a buffer order
        $order_check_query = "SELECT buffer_order_id, quantity, oi.item_name FROM orders o 
                            JOIN order_items oi ON o.order_id = oi.order_id
                            WHERE o.order_id = '$order_id'";

        $order_result = mysqli_query($conn, $order_check_query);

        $order_row = mysqli_fetch_assoc($order_result);

        if ($order_row) {

            $buffer_order_id = $order_row['buffer_order_id']; // Buffer order ID (e.g., 2711)
            $existing_qty = $order_row['quantity']; // Existing quantity in the current order (e.g., 1500)
            $item_name_test = $order_row['item_name']; // Existing quantity in the current order (e.g., 1500)

            if ($buffer_order_id != 0) {


                // Get the quantity of the buffer order (could be negative or positive)
                $buffer_order_check_query = "SELECT oi.quantity FROM orders o 
                                            JOIN order_items oi ON o.order_id = oi.order_id
                                            WHERE o.order_id = '$buffer_order_id'";

                $buffer_order_result = mysqli_query($conn, $buffer_order_check_query);
                $buffer_order_row = mysqli_fetch_assoc($buffer_order_result);
                $buffer_qty = $buffer_order_row['quantity']; // Buffer order quantity (e.g., -200)

                // Add the change in quantity to the buffer order (if customer order decreases)
                if ($plants_quantity < $existing_qty) {
                    // Decrease the quantity
                    $buffer_qty += ($existing_qty - $plants_quantity); // Add the reduction to the buffer order quantity
                } else if ($plants_quantity > $existing_qty) {
                    // Increase the quantity
                    $buffer_qty -= ($plants_quantity - $existing_qty); // Subtract the increase from the buffer order quantity
                }

                // Update the buffer order with the new quantity
                $update_buffer_order_query = "UPDATE order_items SET quantity = '$buffer_qty' WHERE order_id = '$buffer_order_id'";
                $update_buffer_order_query_done = mysqli_query($conn, $update_buffer_order_query);

                if ($update_buffer_order_query_done) {
                    // Fetch the updated buffer order quantity after the change
                    $buffer_order_check_query = "SELECT oi.quantity FROM orders o 
                                                JOIN order_items oi ON o.order_id = oi.order_id
                                                WHERE o.order_id = '$buffer_order_id'";

                    $buffer_order_result = mysqli_query($conn, $buffer_order_check_query);
                    $buffer_order_row = mysqli_fetch_assoc($buffer_order_result);
                    $new_updated_buffer_qty = $buffer_order_row['quantity']; // New buffer order quantity after update

                    // // Check if the new quantity is valid (e.g., negative quantities should be allowed)
                    // if ($new_updated_buffer_qty < 0) {
                    //     // Handle error: negative buffer quantity after update
                    //     $_SESSION['status'] = "Error: Buffer order quantity cannot be negative.";
                    //     $_SESSION['status_code'] = "error";
                    //     header("Location: ../orders.php");
                    //     exit();
                    // }
                } else {
                    $_SESSION['status'] = "Error updating buffer order quantity.";
                    $_SESSION['status_code'] = "error";
                    header("Location: ../../sale_orders.php");
                    exit();
                }
            } else {

                $order_status = 'Processing-S&G';

                // STEP 1: Reduce plants_quantity using available buffer orders if delivery date overlaps
                $buffer_fetch_query = "SELECT o.order_id, o.delivery_date, oi.quantity 
                           FROM orders o 
                           JOIN order_items oi ON o.order_id = oi.order_id 
                           WHERE o.customer_name = 'Buffer Order' 
                             AND oi.item_name = '$item_name_test' 
                             AND o.delivery_date = '$delivery_date'
                           ORDER BY o.order_id ASC";



                $buffer_result = mysqli_query($conn, $buffer_fetch_query);

                if ($buffer_result && mysqli_num_rows($buffer_result) > 0) {
                    while ($buffer = mysqli_fetch_assoc($buffer_result)) {

                        $buffer_order_id_to_use = $buffer['order_id'];
                        $buffer_qty_existing = (int)$buffer['quantity'];


                        $qty_to_deduct = min($plants_quantity, $buffer_qty_existing); // still allows negative

                        $updated_buffer_qty = $buffer_qty_existing - $qty_to_deduct;

                        $update_buffer_query = "UPDATE order_items 
                                        SET quantity = '$updated_buffer_qty' 
                                        WHERE order_id = '$buffer_order_id_to_use'";

                        mysqli_query($conn, $update_buffer_query);

                        // Proceed to update the main order details
                        $update_order_query = "UPDATE orders 
                                SET customer_name='$customer_name', 
                                    customer_mobile='$customer_mobile', 
                                    customer_address='$customer_address', 
                                    order_date='$order_date', 
                                    delivery_date='$delivery_date', 
                                    sowing_date='$sowing_date', 
                                    total_amount='$total_amount', 
                                    transport_charges='$transport_charges', 
                                    advance_payment='$advance_payment', 
                                    balance='$balance', 
                                    order_status='$order_status', 
                                    payment_mode='$payment_mode', 
                                    UTRNo='$utr_no', 
                                    cheque_no='$cheque_no', 
                                    delivery_mode='$delivery_mode',
                                    buffer_order_id = '$buffer_order_id_to_use'
                                WHERE order_id='$order_id'";

                        $result_order = mysqli_query($conn, $update_order_query);

                        // Fetch the item_name associated with the provided item_id
                        $item_name = '';
                        $fetch_item_name_query = "SELECT item_name FROM items_master WHERE item_id='$item_id'";
                        $item_result = mysqli_query($conn, $fetch_item_name_query);

                        if ($item_result && mysqli_num_rows($item_result) > 0) {
                            $item_row = mysqli_fetch_assoc($item_result);
                            $item_name = $item_row['item_name'];
                        }

                        // Update order_items table
                        $update_order_item_query = "UPDATE order_items 
                                        SET item_id='$item_id', 
                                            item_name='$item_name', 
                                            Price='$Price_to_display', 
                                            quantity='$plants_quantity' 
                                        WHERE order_id='$order_id'";
                        $result_order_item = mysqli_query($conn, $update_order_item_query);

                        // Check if the updates were successful
                        if ($result_order && $result_order_item) {
                            // Set success message
                            $_SESSION['status'] = "Order updated successfully!";
                            $_SESSION['status_code'] = "success";

                            // Redirect back to the orders page with success message
                            header('Location: ../../sale_orders.php');
                            exit();
                        } else {
                            // If there was an error in executing the queries, set an error message and redirect
                            $_SESSION['status'] = "Error updating order. Please try again.";
                            $_SESSION['status_code'] = "error";
                            header("Location: ../../sale_orders.php");
                            exit();
                        }
                    }
                }
            }


            // Proceed to update the main order details
            $update_order_query = "UPDATE orders 
                                SET customer_name='$customer_name', 
                                    customer_mobile='$customer_mobile', 
                                    customer_address='$customer_address', 
                                    order_date='$order_date', 
                                    delivery_date='$delivery_date', 
                                    sowing_date='$sowing_date', 
                                    total_amount='$total_amount', 
                                    transport_charges='$transport_charges', 
                                    advance_payment='$advance_payment', 
                                    balance='$balance', 
                                    order_status='$order_status', 
                                    payment_mode='$payment_mode', 
                                    UTRNo='$utr_no', 
                                    cheque_no='$cheque_no', 
                                    delivery_mode='$delivery_mode'
                                WHERE order_id='$order_id'";

            $result_order = mysqli_query($conn, $update_order_query);

            // Fetch the item_name associated with the provided item_id
            $item_name = '';
            $fetch_item_name_query = "SELECT item_name FROM items_master WHERE item_id='$item_id'";
            $item_result = mysqli_query($conn, $fetch_item_name_query);

            if ($item_result && mysqli_num_rows($item_result) > 0) {
                $item_row = mysqli_fetch_assoc($item_result);
                $item_name = $item_row['item_name'];
            }

            // Update order_items table
            $update_order_item_query = "UPDATE order_items 
                                        SET item_id='$item_id', 
                                            item_name='$item_name', 
                                            Price='$Price_to_display', 
                                            quantity='$plants_quantity' 
                                        WHERE order_id='$order_id'";
            $result_order_item = mysqli_query($conn, $update_order_item_query);

            // Check if the updates were successful
            if ($result_order && $result_order_item) {
                // Set success message
                $_SESSION['status'] = "Order updated successfully!";
                $_SESSION['status_code'] = "success";

                // Redirect back to the orders page with success message
                header('Location: ../../sale_orders.php');
                exit();
            } else {
                // If there was an error in executing the queries, set an error message and redirect
                $_SESSION['status'] = "Error updating order. Please try again.";
                $_SESSION['status_code'] = "error";
                header("Location: ../../sale_orders.php");
                exit();
            }
        } else {
            echo 'nhi mila';
            $_SESSION['status'] = "Error: Order not found.";
            $_SESSION['status_code'] = "error";
            header("Location: ../../sale_orders.php");
            exit();
        }
    } else {
        // If the form is not submitted via POST method, redirect to some error page or home page
        header("Location: ../error.php");
        exit();
    }
    ?>
