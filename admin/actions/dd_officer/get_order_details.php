<?php
// Include your database connection file here
include '../../../config/database.php';
include '../../../config/function.php';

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
                                <h2 class=""><span><i class="fa-solid fa-truck-arrow-right m-1"></i></span>Delivery Details</h2>
                            </div>
                            <div class="col-md-3 text-right">
                                <img src="../assets/uploads/logos/AdminLTELogo.png" alt="Icon" width="50" height="50" class="mr-2">
                                <!-- <span class="text-muted">icon.jpg</span> -->
                            </div>
                        </div>
                    </div>

                    <?php

                    // Query to fetch order and order item details from the database
                    $query = "SELECT 
                    o.order_id, o.customer_name, o.customer_mobile, o.customer_address, o.order_date, 
                    o.delivery_date, o.total_amount, o.advance_payment, o.balance, o.order_status, 
                    o.created_date, o.delivery_mode, 
                    COALESCE(dl.lot_nos, 'Not Alloted') AS lot_nos, 
                    COALESCE(dl.total_alloted_trays, 'Not Alloted') AS total_alloted_trays, 
                    oi.order_item_id, oi.quantity, oi.Price, 
                    im.item_name, ic.category_name, iv.variation_value, iv.variation_type,
                    t.transport_id, t.driver_name, t.vehicle_no, t.entry_reading, t.exit_reading, t.platform_no, t.delivery_charges, t.out_date
                FROM 
                    orders o 
                JOIN 
                    order_items oi ON o.order_id = oi.order_id 
                JOIN 
                    items_master im ON oi.item_id = im.item_id 
                JOIN 
                    items_categories ic ON im.category_id = ic.category_id 
                JOIN 
                    items_variations iv ON im.variation_id = iv.variation_id 
                LEFT JOIN 
                    delivery dl ON o.order_id = dl.order_id 
                LEFT JOIN 
                    transports t ON o.order_id = t.order_id 
                WHERE 
                    o.order_id  = $order_id";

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
                                <p class="">
                                    <span class="badge" style="background-color: <?php
                                                                                    if (
                                                                                        $order_data['order_status'] === 'Processing-G&C'
                                                                                    ) {
                                                                                        echo '#ffa213';
                                                                                    } else if ($order_data['order_status'] === 'Dispatched') {
                                                                                        echo '#97E7E5';
                                                                                    } else {
                                                                                        echo '#009DD1'; // You can set a default color here
                                                                                    }
                                                                                    ?>;
                                                                color : <?php
                                                                                    if (
                                                                                        $order_data['order_status'] === 'Processing-G&C'
                                                                                    ) {
                                                                                        echo 'black';
                                                                                    } else if ($order_data['order_status'] === 'Dispatched') {
                                                                                        echo 'black';
                                                                                    } else {
                                                                                        echo 'white'; // You can set a default color here
                                                                                    }
                                                                                    ?>;">
                                        <?php echo $order_data['order_status']; ?>
                                    </span>
                                </p>
                                <!-- <p class="text-muted"><span class="badge badge-warning"><?php echo $order_data['order_status'] == 'Processing-S&G' || $order_data['order_status'] == 'Processing-G&C' ? 'Inprogress' : $order_data['order_status'] ?></span></p> -->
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
                                        <td><b><?php echo $order_data['item_name']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>रोपांची संख्या :</td>
                                        <td><b><?php echo $order_data['quantity'] . " Plants"; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>ऑर्डर दिनांक :</td>
                                        <td><b><?php echo formatDate($order_data['order_date']); ?></b></td>
                                    </tr>
                                    <!-- <tr>
                                        <td>डिलिव्हरी दिनांक :</td>
                                        <td><b><?php echo formatDateRange($order_data['delivery_date']); ?></b></td>
                                    </tr> -->
                                    <tr>
                                        <td>Delivery Mode (डिलिव्हरी पद्धत)</td>
                                        <td><b><?php echo $order_data["delivery_mode"]; ?></b></td>
                                    </tr>
                                    <tr>
                                    <tr>
                                        <td>Total Amount (एकूण रक्कम) :</td>
                                        <td><b>₹<?php echo $order_data['total_amount']; ?></b></td>
                                    </tr>
                                    <td>Advance Payment (ऍडव्हान्स) :</td>
                                    <td><b>₹<?php echo $order_data['advance_payment']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Balance (शिल्लक):</td>
                                        <td><b>₹<?php echo $order_data['balance']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Payable amount (देयक रक्कम) :</td>
                                        <td><b>₹<?php echo $order_data['balance']; ?></b></td>
                                    </tr>
                                    <tr>
                                        <td>Total Alloted Trays :</td>
                                        <td><b>
                                                <?php echo !empty($order_data['total_alloted_trays']) ? $order_data['total_alloted_trays'] . " - Trays " : 'Not Alloted'; ?>
                                            </b></td>
                                    </tr>

                                    <tr>
                                        <td>Alloted lot Nos :</td>
                                        <td><b>
                                                <?php echo !empty($order_data['lot_nos']) ? $order_data['lot_nos'] : 'Not Alloted'; ?>
                                            </b></td>
                                    </tr>
                                    <tr>
                                        <td>Alloted Transport :</td>
                                        <td><b>
                                                <?php echo !empty($order_data['transport_id']) ? "Alloted" : 'Not Alloted'; ?>
                                            </b></td>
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