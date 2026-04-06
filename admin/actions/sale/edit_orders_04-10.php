
<?php
require '../../../config/database.php';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $order_id = $_POST['order_id'] ?? '';
    $is_today_delivered = $_POST['is_today_delivered'];
    $customer_name = $_POST['name'] ?? '';
    $customer_mobile = $_POST['mobile'] ?? '';
    $customer_address = $_POST['address'] ?? '';
    $order_date = isset($is_today_delivered) && $is_today_delivered == 1 ? $_POST['OrderDate_when_today_delivered'] : $_POST['OrderDate'];
    $sowing_date = isset($is_today_delivered) && $is_today_delivered == 1 ? $_POST['sowing_date_when_today_delivered'] : $_POST['sowing_date'];
    $delivery_date = $_POST['delivery_dateToStore'] ?? '';
    // Format the delivery date
    $delivery_date_from = DateTime::createFromFormat('d-M-Y', explode(' - ', $delivery_date)[0]);
    $delivery_date_to = DateTime::createFromFormat('d-M-Y', explode(' - ', $delivery_date)[1]);
    // Display the formatted dates
    $delivery_date = $delivery_date_from->format('d-m-Y') . ' - ' . $delivery_date_to->format('d-m-Y');

    $plants_quantity = $_POST['PlantsQty'] ?? '';
    $total_amount = $_POST['TotalAmount'] ?? '';
    $advance_payment = $_POST['AdvancePayment'] ?? '';
    $balance = $_POST['Balance'] ?? '';
    $item_id = isset($is_today_delivered) && $is_today_delivered == 1 ? $_POST['item_name_when_today_delivered'] : $_POST['item_name'];
    $order_status = isset($is_today_delivered) && $is_today_delivered == 1 ? 'New Order' : $_POST['order_status'];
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

    // Check if order is marked as delivered today
    $is_today_delivered_query = "SELECT o.is_today_delivered, o.order_id, oi.quantity
                                    FROM orders o 
                                    LEFT JOIN order_items oi ON o.order_id = oi.order_id
                                    WHERE o.order_id = '$order_id'";

    $result_is_today_delivered = mysqli_query($conn, $is_today_delivered_query);
    $row_is_today_delivered = mysqli_fetch_assoc($result_is_today_delivered);
    if ($row_is_today_delivered['is_today_delivered'] == 1) {
        // Format the delivery date
        $beforeEditingQty = $row_is_today_delivered['quantity'];
       
        // Check for the existence of another record with same item, customer (Buffer), and delivery date
        $buffer_order_check_query = "SELECT o.* ,oi.quantity FROM orders o   
                                     LEFT JOIN order_items oi ON o.order_id = oi.order_item_id
                                     WHERE customer_name = 'Buffer Order' AND oi.item_id = '$item_id' 
                                     AND o.delivery_date = '$delivery_date'";

        $buffer_order_result = mysqli_query($conn, $buffer_order_check_query);

        $buffer_order_row = mysqli_fetch_assoc($buffer_order_result);

        if ($buffer_order_row) {
            // If found, add current quantity to the existing one
            $BufferOrderNewQty = $buffer_order_row['quantity'] + $beforeEditingQty;
            $BufferOrderNewQtyTemp = $BufferOrderNewQty - $beforeEditingQty;
             
            // Update the Buffer order's quantity
            $buffer_order_id = $buffer_order_row['order_id'];
            
            $update_buffer_order_query = "UPDATE order_items SET quantity = '$BufferOrderNewQty' WHERE order_id = '$buffer_order_id' AND item_id = '$item_id'";
            mysqli_query($conn, $update_buffer_order_query);
            
            if($update_buffer_order_query){
                $UpdatedBufferOrderQty = "SELECT quantity from order_items where order_id = $buffer_order_id";
                $result_UpdatedBufferOrderQty = mysqli_query($conn, $UpdatedBufferOrderQty);
                $row_UpdatedBufferOrderQty = mysqli_fetch_assoc($result_UpdatedBufferOrderQty);
                $BufferOrderNewUpdatedQty = $row_UpdatedBufferOrderQty['quantity']; 

                if($plants_quantity <= $BufferOrderNewUpdatedQty){
                    $new_qty = $BufferOrderNewUpdatedQty - $plants_quantity;     
                }else{
                    $update_buffer_order_query = "UPDATE order_items SET quantity = '$BufferOrderNewQtyTemp' WHERE order_id = '$buffer_order_id' AND item_id = '$item_id'";
                    mysqli_query($conn, $update_buffer_order_query);
                           
                        $_SESSION['status'] = "Error: Total quantity cannot exceed $BufferOrderNewUpdatedQty";
                        $_SESSION['status_code'] = "error";
                        header("Location: ../../sale_orders.php");
                        exit();
                   }
            }

            // Update the Buffer order's quantity
            $buffer_order_id = $buffer_order_row['order_id'];
            $update_buffer_order_query = "UPDATE order_items SET quantity = '$new_qty' WHERE order_id = '$buffer_order_id' AND item_id = '$item_id'";
            mysqli_query($conn, $update_buffer_order_query);
        }
    }

    // Update orders table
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
    // If the form is not submitted via POST method, redirect to some error page or home page
    header("Location: ../error.php");
    exit();
}
