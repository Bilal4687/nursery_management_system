<style>
    .dashboard-card-table th,
    .dashboard-card-table td {
        border: none;
        padding: 0 !important;
        /* You can adjust the border properties as needed */
    }

    /* Style for the table container */
    .card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        padding: 25px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    /* Table styles */
    table#TargetSaleTable {
        background: #ffffff;
        font-size: 16px;
        border-radius: 10px;
        overflow: hidden;
    }

    /* Header row */
    #TargetSaleTable thead {
        background-color: #f9f9f9 !important;
        color: black !important;
        text-transform: uppercase;
        font-weight: bold;
    }

    /* Hover effect for rows */
    #TargetSaleTable tbody tr:hover {
        background-color: #f9f9f9;
        transition: all 0.3s ease;
    }

    /* Badge styles */
    .badge-danger {
        background-color: #dc3545;
        color: white;
    }

    .badge-success {
        background-color: #28a745;
        color: white;
    }

    .badge-light {
        background-color: #f8f9fa;
        color: #6c757d;
    }

    .badge-secondary {
        background-color: #6c757d;
        color: white;
    }

    /* Button styles */
    .btn-primary {
        background-color: #007bff;
        border: none;
    }

    .btn-primary:hover {
        background-color: #0056b3;
    }
</style>




<!-- Main content -->
<section class="content">
    <div class="container-fluid">
        <div class="row justify-content-center">
                   <?php

            // Initialize the dispatch count
            $dispatch_count = 0;

            // SQL Query to get the dispatch count
            $sql_dispatch_count = "SELECT COUNT(*) AS dispatch_count FROM orders WHERE order_status = 'Dispatched'";

            // Execute the query and fetch the result
            $result_dispatch_count = $conn->query($sql_dispatch_count);
            if ($result_dispatch_count->num_rows > 0) {
                $row = $result_dispatch_count->fetch_assoc();
                $dispatch_count = $row['dispatch_count'];
            }


            ?>
            <div class="col-xxl-4 col-lg-6 col-md-6 col-12">
                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Dispatch</b></h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Dispatched</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $dispatch_count; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>

            <?php

            // Initialize the dispatch count
            $delivered_count = 0;

            // SQL Query to get the delivered count
            $sql_delivered_count = "SELECT COUNT(*) AS delivered_count FROM orders WHERE order_status = 'Delivered'";

            // Execute the query and fetch the result
            $result_delivered_count = $conn->query($sql_delivered_count);
            if ($result_delivered_count->num_rows > 0) {
                $row = $result_delivered_count->fetch_assoc();
                $delivered_count = $row['delivered_count'];
            }


            ?>


            <div class="col-xxl-4 col-lg-6 col-md-6 col-12">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Delivery </b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <!-- <td class="">Pending</td> -->
                                    <td class="">Delivered</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <!-- <td>0</td> -->
                                    <td><?php echo $delivered_count ?></td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class=" fas fa-file-invoice"></i>
                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>
        </div>
        <!-- Info boxes -->
        <div class="card shadow-sm rounded-lg border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-hover text-center align-middle mb-0"
                        id="TargetSaleTable">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th>#</th>
                                <th style="display: none;">D qty</th>
                                <th style="display: none;">P Qty</th>
                                <th>Delivery Date</th>
                                <th>Variety Name</th>
                                <th>Delivered Order Qty</th>
                                <th>Pending Order Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            function formatDateRangeNew($delivery_date)
                            {
                                // Split date ranges (if any)
                                $dateRange = explode(' - ', $delivery_date);

                                // Iterate over each date in the range and format it
                                $formattedRange = array_map(function ($date) {
                                    // Check the date format and convert to DateTime object
                                    if (DateTime::createFromFormat('Y-m-d', $date)) {
                                        $dateObj = DateTime::createFromFormat('Y-m-d', $date);
                                    } elseif (DateTime::createFromFormat('d-M-Y', $date)) {
                                        $dateObj = DateTime::createFromFormat('d-M-Y', $date);
                                    } elseif (DateTime::createFromFormat('d-m-Y', $date)) {
                                        $dateObj = DateTime::createFromFormat('d-m-Y', $date);
                                    } else {
                                        return $date; // Return as-is if none of the formats match
                                    }
                                    // Convert to DD-MMM-YYYY format
                                    return $dateObj->format('d-M-Y');
                                }, $dateRange);

                                // Join back the range if it was split, or return the formatted date
                                return implode(' - ', $formattedRange);
                            }


                            $current_date = date('Y-m-d');

                            // SQL query
                            $sql = "SELECT 
                                o.delivery_date, 
                                oi.item_name AS variety_name,
                                GROUP_CONCAT(o.order_id) AS order_ids,  -- Concatenate order_ids separated by commas
                                SUM(CASE WHEN o.order_status = 'Delivered' THEN oi.quantity ELSE 0 END) AS delivered_ordered,
                                SUM(CASE WHEN o.order_status IN ('Processing-S&G', 'Processing-G&C') THEN oi.quantity ELSE 0 END) AS pending_ordered
                            FROM 
                                orders o
                            JOIN 
                                order_items oi ON o.order_id = oi.order_id
                            WHERE 
                                o.order_status IN ('Delivered', 'Processing-S&G', 'Processing-G&C')
                                AND o.customer_name != 'Buffer Order'  -- Exclude orders with 'Buffer Order' as customer name
                                AND STR_TO_DATE(SUBSTRING_INDEX(o.delivery_date, ' - ', 1), '%d-%m-%Y') <= CURDATE()  -- Compare the start date with current date
                                AND STR_TO_DATE(SUBSTRING_INDEX(o.delivery_date, ' - ', -1), '%d-%m-%Y') >= CURDATE()  -- Compare the end date with current date
                            GROUP BY 
                                o.delivery_date, oi.item_name
                            ORDER BY 
                                o.delivery_date, oi.item_name;";

                            $result = $conn->query($sql);
                            $so = 1;

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $variety_name = $row['variety_name'];
                                    $order_ids = $row['order_ids'];
                                    $delivered_ordered = $row['delivered_ordered'];
                                    $pending_ordered = $row['pending_ordered'];
                                    $delivery_date = formatDateRangeNew($row['delivery_date']);
                                    ?>
                                    <tr>
                                        <td class="fw-bold"><?= $so; ?></td>
                                        <td style="display: none;"><?= $delivered_ordered; ?></td>
                                        <td style="display: none;"><?= $pending_ordered; ?></td>
                                        <td class="text-primary"><?= $delivery_date; ?></td>
                                        <td><?= $variety_name ?></td>
                                        <td>
                                            <span
                                                class="badge <?= isset($delivered_ordered) && $delivered_ordered == 0 ? 'badge-danger' : 'badge-success' ?>">
                                                <?= $delivered_ordered ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                class="badge <?= isset($pending_ordered) && $pending_ordered == 0 ? 'badge-light' : 'badge-secondary' ?>">
                                                <?= $pending_ordered ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class='btn btn-primary btn-sm rounded-pill eye-button px-3'
                                                data-order-ids="<?= $order_ids; ?>">
                                                <i class='fas fa-eye'></i> View
                                            </button>
                                        </td>
                                    </tr>
                                    <?php
                                    $so++;
                                }
                            } else {
                                echo "<tr><td colspan='6'>No data found</td></tr>";
                            }
                            ?>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td></td>
                                <td></td>
                                <td><strong>Total:</strong></td>
                                <td id="TotalDeliveredOrders">0</td>
                                <td id="TotalPendingOrders">0</td>
                                <td colspan="2"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>



        <div class="modal fade" id="orderDetailsModal" tabindex="-1" role="dialog"
            aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="orderDetailsModalLabel">Order Details</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <table class="table table-sm table-bordered" id="orderDetailsTable">
                            <thead class="thead-light">
                                <tr class="text-center">
                                    <th>Order Id</th>
                                    <th>Customer Name</th>
                                    <th>Customer Mobile</th>
                                    <th>Order Qty</th>
                                    <th>Order Status</th>
                                </tr>
                            </thead>
                            <tbody id="orderDetailsBody">
                                <!-- Order details will be loaded here -->
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td class="text-center" colspan="3"><strong>Total</strong></td>
                                    <td class="text-center" id="totalOrderQty">0</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="modal-footer justify-content-center">
                        <button type="button" class="btn btn-secondary curve-card" data-dismiss="modal">Close</button>
                    </div>

                </div>
            </div>
        </div>
        <div class="row">

            <!-- <div class="col-lg-12 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Production </b>
                        </h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Sowing <i class="ml-3 ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Germinating <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Growing <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Caring <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Sorting <i class="ml-3 fa-solid fa-arrow-right"></i></td>
                                    <td class=""> Stocking </td>
                                    </td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>
                                    <td>0</td>





                                </tr>
                            </tbody>
                        </table>

                    </div>
                    <div class="icon">
                        <i class="fa-solid fa-industry"></i>

                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->

            <!--  <?php

            // Initialize counts
            $new_order_count = 0;
            $in_gc_count = 0;
            $in_sg_count = 0;
            $completed_count = 0;

            // SQL Queries
            $sql_new_order = "SELECT COUNT(*) AS new_order_count FROM orders WHERE order_status = 'New Order' AND customer_name != 'Buffer Order'";
            $sql_in_sg = "SELECT COUNT(*) AS sg_count FROM orders WHERE order_status = 'Processing-S&G' AND customer_name != 'Buffer Order'";
            $sql_in_gc = "SELECT COUNT(*) AS gc_count FROM orders WHERE order_status = 'Processing-G&C' AND customer_name != 'Buffer Order'";
            $sql_completed = "SELECT COUNT(*) AS completed_count FROM orders WHERE order_status = 'Completed' AND customer_name != 'Buffer Order'";

            // Fetch New Order Count
            $result_new_order = $conn->query($sql_new_order);
            if ($result_new_order->num_rows > 0) {
                $row = $result_new_order->fetch_assoc();
                $new_order_count = $row['new_order_count'];
            }

            // Fetch In-Progress Count
            $result_in_sg = $conn->query($sql_in_sg);

            if ($result_in_sg->num_rows > 0) {
                $row = $result_in_sg->fetch_assoc();
                $in_sg_count = $row['sg_count'];
            }

            $result_in_gc = $conn->query($sql_in_gc);

            if ($result_in_gc->num_rows > 0) {
                $row = $result_in_gc->fetch_assoc();
                $in_gc_count = $row['gc_count'];
            }

            // Fetch Completed Count
            $result_completed = $conn->query($sql_completed);
            if ($result_completed->num_rows > 0) {
                $row = $result_completed->fetch_assoc();
                $completed_count = $row['completed_count'];
            }


            ?>

            <div class="col-xxl-4 col-lg-6 col-md-6 col-12">
                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b>Orders</b></h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">New Order</td>
                                    <td class="">Processing-S&G </td>
                                    <td class="">Processing-G&C </td>
                                    <td class="">Completed</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $new_order_count; ?></td>
                                    <td><?php echo $in_sg_count; ?></td>
                                    <td><?php echo $in_gc_count; ?></td>
                                    <td><?php echo $completed_count; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div>


            <?php
            // Initialize counts for individual orders
            $individual_new_order_count = 0;
            $individual_in_sg_count = 0;
            $individual_in_gc_count = 0;
            $individual_completed_count = 0;

            // SQL Queries for individual orders
            $sql_individual_new_order = "SELECT COUNT(*) AS new_order_count FROM orders WHERE order_status = 'New Order' AND customer_name = 'Buffer Order'";
            $sql_individual_in_sg = "SELECT COUNT(*) AS in_sg_count FROM orders WHERE order_status = 'Processing-S&G' AND customer_name = 'Buffer Order'";
            $sql_individual_in_gc = "SELECT COUNT(*) AS in_gc_count FROM orders WHERE order_status = 'Processing-G&C' AND customer_name = 'Buffer Order'";
            $sql_individual_completed = "SELECT COUNT(*) AS completed_count FROM orders WHERE order_status = 'Completed' AND customer_name = 'Buffer Order'";

            // Fetch New Order Count for individual orders
            $result_individual_new_order = $conn->query($sql_individual_new_order);
            if ($result_individual_new_order->num_rows > 0) {
                $row = $result_individual_new_order->fetch_assoc();
                $individual_new_order_count = $row['new_order_count'];
            }

            // Fetch In-Progress Count for individual orders
            $result_individual_in_sg = $conn->query($sql_individual_in_sg);
            if ($result_individual_in_sg->num_rows > 0) {
                $row = $result_individual_in_sg->fetch_assoc();
                $individual_in_sg_count = $row['in_sg_count'];
            }

            $result_individual_in_gc = $conn->query($sql_individual_in_gc);
            if ($result_individual_in_gc->num_rows > 0) {
                $row = $result_individual_in_gc->fetch_assoc();
                $individual_in_gc_count = $row['in_gc_count'];
            }

            // Fetch Completed Count for individual orders
            $result_individual_completed = $conn->query($sql_individual_completed);
            if ($result_individual_completed->num_rows > 0) {
                $row = $result_individual_completed->fetch_assoc();
                $individual_completed_count = $row['completed_count'];
            }

            ?>

            <div class="col-xxl-4 col-lg-6 col-md-6 col-12">
                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b>Buffer Order</b></h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">New Order</td>
                                    <td class="">Processing-S&G </td>
                                    <td class="">Processing-G&C </td>
                                    <td class="">Completed</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $individual_new_order_count; ?></td>
                                    <td><?php echo $individual_in_sg_count; ?></td>
                                    <td><?php echo $individual_in_gc_count; ?></td>
                                    <td><?php echo $individual_completed_count; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->

            <!-- 
            <?php
            // SQL query to calculate the total expiry count from the wastage field
            $expiry_query = "SELECT SUM(wastage) AS total_expiry FROM lot_sorting";
            $result = $conn->query($expiry_query);

            // Fetch the total expiry count
            $total_expiry = 0;
            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $total_expiry = $row['total_expiry'];
            }
            ?>


            <div class="col-lg-4 col-6">
                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h4 class=""><b style="color: #3a3f44;">Expired</b></h4>
                        <table class="table dashboard-card-table table-sm table text-center">
                            <thead>
                                <tr>
                                    <td class="">Expired Trays</td>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><?php echo $total_expiry; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="icon">
                        <i class="fa-solid fa-indian-rupee-sign"></i>
                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->








            <!-- 
            <div class="col-lg-3 col-6">

                <div class="curve-card small-box base-bg-color">
                    <div class="inner">
                        <h3>50</h3>
                        <p>Dispatch & Deliver Orders
                        </p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <a href="#" class="small-box-footer curve-card">View More <i class="fas fa-arrow-circle-right"></i></a>
                </div>
            </div> -->

            <!-- <div class="col-md-8 offset-md-2 mt-3">
                <form action="simple-results.html">
                    <h2 class="text-center">Check Status</h2>
                    <div class="input-group">
                        <input type="search" class="form-control form-control-lg" placeholder="Type Batch No/Lot No , Order No ,Customer Name">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-lg btn-default">
                                <i class="fa fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div> -->

        </div>



    </div>
    <!--/. container-fluid -->
</section>
<!-- /.content -->