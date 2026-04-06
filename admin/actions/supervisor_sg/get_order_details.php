<?php
// Include your database connection file here
include '../../../config/database.php';
require('../../../config/function.php');

// Check if order_id is set in the GET request
if (isset($_GET['order_id'])) {
    // Sanitize the input to prevent SQL injection
    $order_id = mysqli_real_escape_string($conn, $_GET['order_id']);


    // Output the order details
?>
    <div class="row">
        <div class="col-md-12">
            <div class="row justify-content-center">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-9">
                                <h2 class=""><span><i class="fas fa-shopping-cart m-1"></i></span>Order Details</h2>
                            </div>
                            <div class="col-md-3 text-right">
                                <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                <!-- <span class="text-muted">icon.jpg</span> -->
                            </div>
                        </div>
                    </div>

                    <?php

                    // Query to fetch order and order item details from the database
                    $query = "SELECT o.is_today_delivered, o.order_id, o.customer_name, o.customer_mobile, o.customer_address, o.order_date, o.delivery_date, o.total_amount, o.advance_payment, o.balance, o.order_status, o.created_date, oi.order_item_id, oi.quantity, oi.Price, im.item_name, ic.category_name, iv.variation_value, iv.variation_type 
                                            FROM orders o 
                                            JOIN order_items oi ON o.order_id = oi.order_id 
                                            JOIN items_master im ON oi.item_id = im.item_id 
                                            JOIN items_categories ic ON im.category_id = ic.category_id 
                                            JOIN items_variations iv ON im.variation_id = iv.variation_id 
                                            WHERE o.order_id = $order_id";

                    $result = mysqli_query($conn, $query);

                    if ($result && mysqli_num_rows($result) > 0) {
                        $order_data = mysqli_fetch_assoc($result);
                        // $item_data = mysqli_fetch_assoc($result);
                    } else {
                        // Handle no data found
                        exit("No data found");
                    }
                    ?>

                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <strong>Order Date & Time:</strong>
                                <p class="text-muted"><b><?php echo $order_data['created_date']; ?></b></p>
                            </div>
                            <div class="col-md-4">
                                <strong>Order ID:</strong>
                                <p class="text-muted"><b><?php echo "ARV" . $order_data['order_id']; ?></b></p>
                            </div>
                            <div class="col-md-4">
                                <strong>Customer Name:</strong>
                                <p class="text-muted"><b><?php echo $order_data['customer_name']; ?></b></p>
                            </div>
                            <div class="col-md-4">
                                <strong>Customer Mobile:</strong>
                                <p class="text-muted"><b><?php echo $order_data['customer_mobile']; ?></b></p>
                            </div>
                            <div class="col-md-4">
                                <strong>Order Status:</strong>
                                <p class="text-muted">
                                    <span class="badge" style="<?php
                                                                // Initialize the badge style
                                                                $badge_style = '';

                                                                // Determine the badge class and style based on the order status and delivery condition
                                                                if ($order_data['is_today_delivered'] == 1 && $order_data['order_status'] == 'New Order') {
                                                                    // If the order is delivered today and is a new order, apply custom background color
                                                                    echo 'background-color: #f6de4b; color: #000;'; // Adjust text color if needed
                                                                } else if ($order_data['is_today_delivered'] == 0 && $order_data['order_status'] == 'New Order') {
                                                                    echo 'background-color: #007bff; color: #fff;';
                                                                } else {
                                                                    echo 'badge-warning';
                                                                }
                                                                ?>">
                                        <!-- Output the status text -->
                                        <?php echo $order_data['is_today_delivered'] == 1 ? 'Processing-S&G' : $order_data['order_status']; ?>
                                    </span>
                                </p>
                            </div>


                            <div class="col-md-4">
                                <strong>Customer Address:</strong>
                                <p class="text-muted"><b><?php echo $order_data['customer_address']; ?></b></p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <table class="table table-bordered">
                                <thead>

                                </thead>
                                <tbody>
                                    <tr>
                                        <td>रोपांचे प्रकार :</td>
                                        <td><b><?php echo $order_data['category_name']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>रोपांची जात :</td>
                                        <td><b><?php echo $order_data['item_name'] . ' - ' . $order_data['variation_value'] . ' ' . $order_data['variation_type']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>रोपांची संख्या :</td>
                                        <td><b><?php echo $order_data['quantity']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>ऑर्डर दिनांक :</td>
                                        <td><b><?php echo formatDate($order_data['order_date']); ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>डिलिव्हरी दिनांक :</td>
                                        <td><b><?php
                                                // Convert delivery_date format
                                                $delivery_date_range = $order_data['delivery_date'];
                                                $delivery_dates = explode(" - ", $delivery_date_range);
                                                $formatted_delivery_dates = [];
                                                foreach ($delivery_dates as $date) {
                                                    $formatted_delivery_dates[] = date('d-M-Y', strtotime($date));
                                                }
                                                $formatted_delivery_date_range = implode(" - ", $formatted_delivery_dates);
                                                $order_data['delivery_date'] = $formatted_delivery_date_range;

                                                echo $order_data['delivery_date']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>ऍडव्हान्स :</td>
                                        <td><b>₹<?php echo $order_data['advance_payment']; ?></b></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>


                </div>
            </div>
        </div>
    </div>
<?php

} else {
    // Handle if order_id is not set
    echo "Error: order_id is not set";
}

// Close the database connection if needed
mysqli_close($conn);
?>