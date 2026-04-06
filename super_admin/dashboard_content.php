    <style>
        .summary .primary {
            background-color: #007bff !important;
            color: white !important;
        }

        .summary .warning {
            background-color: #ffc107 !important;
            color: black !important;
        }

        .summary .secondary {
            background-color: #6c757d !important;
            color: white !important;
        }

        .summary .info {
            background-color: #97E7E5 !important;
            color: black !important;
        }

        .summary .powderblue {
            background-color: #009DD1 !important;
            color: white !important;
        }

        .summary .LightYellow {
            background-color: #f6de4b !important;
            color: black !important;
        }

        .summary .Orange {
            background-color: #ffa213 !important;
            color: black !important;
        }

        .summary .success {
            background-color: #28a745 !important;
            color: white !important;
        }

        .summary .completed {
            background-color: #7ED348 !important;
            color: white !important;
        }

        .summary .danger {
            background-color: #dc3545 !important;
            color: white !important;
        }
    </style>

    <style>
        /* Hide columns by index */
        .summary th:nth-child(1),
        .summary td:nth-child(1),
        /* New Order */
        .summary th:nth-child(6),
        .summary td:nth-child(6),
        /* Completed */
        .summary th:nth-child(7),
        .summary td:nth-child(7)

        /* Cancelled */
            {
            display: none;
        }

        .description-header {
            font-size: 1.0rem;
            font-weight: 700;
        }
    </style>



    <!-- Main content -->
    <section class="content">
        <div class="container-fluid">
            <?php
            // ALL-TIME ORDER STATUS COUNTS & QUANTITY
            $all_time_sql = "SELECT o.order_status,
            COUNT(*) AS total_orders,
            SUM(oi.quantity) AS total_quantity
        FROM orders o
        LEFT JOIN order_items oi ON o.order_id = oi.order_id
        WHERE o.order_status IN ('New Order', 'Completed', 'Cancelled')
        GROUP BY o.order_status";

            $stmt_all = $conn->prepare($all_time_sql);
            $stmt_all->execute();
            $res_all = $stmt_all->get_result();

            $all_time_data = [
                'New Order' => ['orders' => 0, 'qty' => 0],
                'Completed' => ['orders' => 0, 'qty' => 0],
                'Cancelled' => ['orders' => 0, 'qty' => 0],
            ];

            while ($row = $res_all->fetch_assoc()) {
                $all_time_data[$row['order_status']]['orders'] = $row['total_orders'];
                $all_time_data[$row['order_status']]['qty']    = $row['total_quantity'];
            }

            $stmt_all->close();

            // Extract values for easier use
            $new_orders      = $all_time_data['New Order']['orders'];
            $new_qty         = $all_time_data['New Order']['qty'];

            $completed_orders = $all_time_data['Completed']['orders'];
            $completed_qty    = $all_time_data['Completed']['qty'];

            $cancel_orders    = $all_time_data['Cancelled']['orders'];
            $cancel_qty       = $all_time_data['Cancelled']['qty'];

            // -----------------------------------------------------
            // TODAY'S ORDER STATUS COUNTS & QUANTITY
            // -----------------------------------------------------
            $today_sql = "SELECT o.order_status,
            COUNT(*) AS total_orders,
            SUM(oi.quantity) AS total_quantity
        FROM orders o
        LEFT JOIN order_items oi ON o.order_id = oi.order_id
        WHERE DATE(o.created_date) = CURDATE()
        AND o.order_status IN ('New Order', 'Completed', 'Cancelled')
        GROUP BY o.order_status";

            $stmt_today = $conn->prepare($today_sql);
            $stmt_today->execute();
            $res_today = $stmt_today->get_result();

            $today_data = [
                'New Order' => ['orders' => 0, 'qty' => 0],
                'Completed' => ['orders' => 0, 'qty' => 0],
                'Cancelled' => ['orders' => 0, 'qty' => 0],
            ];

            while ($row = $res_today->fetch_assoc()) {
                $today_data[$row['order_status']]['orders'] = $row['total_orders'];
                $today_data[$row['order_status']]['qty']    = $row['total_quantity'];
            }

            $stmt_today->close();

            // Extract today's values
            $today_new_orders      = $today_data['New Order']['orders'];
            $today_new_qty         = $today_data['New Order']['qty'];

            $today_completed_orders = $today_data['Completed']['orders'];
            $today_completed_qty    = $today_data['Completed']['qty'];

            $today_cancel_orders    = $today_data['Cancelled']['orders'];
            $today_cancel_qty       = $today_data['Cancelled']['qty'];















            ?>

            <!-- Info boxes -->
            <div class="row">

                <!-- /.col -->
                <div class="col-md-4">
                    <div class="card card-widget widget-user">
                        <div class="widget-user-header text-light" style="background-color:#007bff;">
                            <h3>New Orders</h3>
                            <h6 class="widget-user-desc">आजचे | एकूण</h6>
                        </div>

                        <div class="widget-user-image">
                            <div class="img-circle elevation-2 d-flex justify-content-center align-items-center"
                                style="width: 90px; height: 90px; background: #fff; margin-top: 16px; z-index: 1; position: absolute;">
                                <i class="fa fa-shopping-cart" style="font-size:40px; color:#007bff;"></i>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row text-center align-items-center">

                                <!-- LEFT : Today's Data -->
                                <div class="col-sm-6" style="border-right: 1px solid #ddd;">
                                    <div class="row">

                                        <div class="col-6 p-0">
                                            <h5 class="description-header"><?= $today_new_orders ?></h5>
                                            <span class="description-text">आजच्या ऑर्डर</span>
                                        </div>

                                        <div class="col-6">
                                            <h5 class="description-header"><?= $today_new_qty ?></h5>
                                            <span class="description-text">आजची रोपे</span>
                                        </div>

                                    </div>
                                </div>

                                <!-- DIVIDER
                                <div class="col-sm-2 d-flex justify-content-center">
                                    <div style="
                    width: 1px;
                    height: 55px;
                    background-color: #d0d0d0;
                    margin: auto;">
                                    </div>
                                </div>-->

                                <!-- RIGHT : Total Data -->
                                <div class="col-sm-6">
                                    <div class="row">

                                        <div class="col-6">
                                            <h5 class="description-header"><?= $new_orders ?></h5>
                                            <span class="description-text">एकूण ऑर्डर</span>
                                        </div>

                                        <div class="col-6">
                                            <h5 class="description-header"><?= $new_qty ?></h5>
                                            <span class="description-text">रोपांची संख्या</span>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>
                </div>


                <!-- /.col -->
                <div class="col-md-4">
                    <div class="card card-widget widget-user">
                        <div class="widget-user-header text-light" style="background-color:#7ED348;">
                            <h3>Completed Orders</h3>
                            <h6 class="widget-user-desc">आजचे | एकूण</h6>
                        </div>

                        <div class="widget-user-image">
                            <div class="img-circle elevation-2 d-flex justify-content-center align-items-center"
                                style="width: 90px; height: 90px; background: #fff; margin-top: 16px; z-index: 1; position: absolute;">
                                <i class="fa fa-check-circle" style="font-size:40px; color:#7ED348;"></i>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row text-center align-items-center">

                                <!-- LEFT : Today's Completed Orders -->
                                <div class="col-sm-6" style="border-right: 1px solid #ddd;">
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="description-header"><?= $today_completed_orders ?></h5>
                                            <span class="description-text">आजच्या पूर्ण</span>
                                        </div>

                                        <div class="col-6">
                                            <h5 class="description-header"><?= $today_completed_qty ?></h5>
                                            <span class="description-text">आजची रोपे</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- DIVIDER
                                <div class="col-sm-2 d-flex justify-content-center">
                                    <div style="width:1px;height:55px;background-color:#d0d0d0;margin:auto;"></div>
                                </div>-->

                                <!-- RIGHT : Total Completed -->
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="description-header"><?= $completed_orders ?></h5>
                                            <span class="description-text">एकूण ऑर्डर</span>
                                        </div>

                                        <div class="col-6">
                                            <h5 class="description-header"><?= $completed_qty ?></h5>
                                            <span class="description-text">रोपांची संख्या</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>


                <!-- /.col -->
                <div class="col-md-4">
                    <div class="card card-widget widget-user">
                        <div class="widget-user-header text-light" style="background-color:#dc3545;">
                            <h3>Cancelled Orders</h3>
                            <h6 class="widget-user-desc">आजचे | एकूण</h6>
                        </div>

                        <div class="widget-user-image">
                            <div class="img-circle elevation-2 d-flex justify-content-center align-items-center"
                                style="width: 90px; height: 90px; background: #fff; margin-top: 16px; z-index: 1; position: absolute;">
                                <i class="fa fa-times-circle" style="font-size:40px; color:#dc3545;"></i>
                            </div>
                        </div>

                        <div class="card-footer">
                            <div class="row text-center align-items-center">

                                <!-- LEFT : Today's Cancelled Orders -->
                                <div class="col-sm-6" style="border-right: 1px solid #ddd;">
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="description-header"><?= $today_cancel_orders ?></h5>
                                            <span class="description-text">आजच्या रद्द</span>
                                        </div>

                                        <div class="col-6">
                                            <h5 class="description-header"><?= $today_cancel_qty ?></h5>
                                            <span class="description-text">आजची रोपे</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- DIVIDER
                                <div class="col-sm-2 d-flex justify-content-center">
                                    <div style="width:1px;height:55px;background-color:#d0d0d0;margin:auto;"></div>
                                </div> -->

                                <!-- RIGHT : Total Cancelled -->
                                <div class="col-sm-6">
                                    <div class="row">
                                        <div class="col-6">
                                            <h5 class="description-header"><?= $cancel_orders ?></h5>
                                            <span class="description-text">एकूण ऑर्डर</span>
                                        </div>

                                        <div class="col-6">
                                            <h5 class="description-header"><?= $cancel_qty ?></h5>
                                            <span class="description-text">रोपांची संख्या</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>
                </div>




            </div>

            <div class="row">

                <div class="col-lg-12 col-12">
                    <div class="card">
                        <div class="card-header d-flex justify-content-center">
                            <h3 class="card-title">Order Progress</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-sm summary" style="margin: 0 auto; text-align: center;">
                                    <thead>
                                        <tr>
                                            <?php
                                            function getBadgeStyle($status)
                                            {
                                                switch ($status) {
                                                    case 'New Order':
                                                        return 'bg-primary'; // Blue color
                                                    case 'Processing-S&G': // Combined for Processing-S&G and Processing-G&C
                                                        return 'LightYellow'; // Yellow color
                                                    case 'Processing-G&C': // Combined for Processing-S&G and Processing-G&C
                                                        return 'Orange'; // Yellow color
                                                        // case 'Inprogress': // Combined for Processing-S&G and Processing-G&C
                                                        //     return 'bg-warning'; // Yellow color
                                                    case 'Dispatched':
                                                        return 'info'; // Powder blue color
                                                    case 'Delivered':
                                                        return 'powderblue'; // Green color
                                                    case 'Completed':
                                                        return 'completed'; // Light green color
                                                    case 'Cancelled':
                                                        return 'bg-danger'; // Red color
                                                    default:
                                                        return 'bg-light'; // Light color
                                                }
                                            }

                                            $single_status_selected = isset($_GET['order_status']) && $_GET['order_status'] !== 'All';

                                            if ($single_status_selected) {
                                                $status = $_GET['order_status'];
                                                $style = getBadgeStyle($status);
                                                echo "<th class='w-100 $style'>$status</th>";
                                            } else {
                                                $all_statuses = [
                                                    'New Order',
                                                    // 'Inprogress', // Combine Processing-S&G and Processing-G&C
                                                    'Processing-S&G',
                                                    'Processing-G&C',
                                                    'Dispatched',
                                                    'Delivered',
                                                    'Completed',
                                                    'Cancelled'
                                                ];

                                                foreach ($all_statuses as $status) {
                                                    $style = getBadgeStyle($status);
                                                    echo "<th class='$style' >$status</th>";
                                                }
                                            }
                                            ?>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <?php
                                            // SQL query to get order counts and total quantities (without date filters)
                                            $order_status_sql = "SELECT o.order_status,
                                                                    COUNT(*) AS order_count,
                                                                    SUM(oi.quantity) AS total_quantity
                                                            FROM orders o
                                                            LEFT JOIN order_items oi ON o.order_id = oi.order_id
                                                            LEFT JOIN items_master im ON oi.item_id = im.item_id
                                                            WHERE o.order_status != 'Done'
                                                            AND DATE(o.updated_at) = CURDATE()  -- Add this condition
                                                            GROUP BY order_status";

                                            // Prepare and execute the SQL query
                                            $stmt = $conn->prepare($order_status_sql);
                                            if ($stmt === false) {
                                                die('Prepare failed: ' . htmlspecialchars($conn->error));
                                            }



                                            $stmt->execute();
                                            $result = $stmt->get_result();
                                            $order_counts = [];
                                            $quantity_sums = [];
                                            while ($row = $result->fetch_assoc()) {
                                                $order_counts[$row['order_status']] = $row['order_count'];
                                                $quantity_sums[$row['order_status']] = $row['total_quantity'];
                                            }
                                            $stmt->close();

                                            // Calculate total order count
                                            $total_order_count = array_sum($order_counts);
                                            // Calculate total quantity
                                            $total_quantity = array_sum($quantity_sums);

                                            // Second Row: Total Count
                                            echo "<tr>";
                                            foreach ($all_statuses as $status) {
                                                $count = isset($order_counts[$status]) ? $order_counts[$status] : 0;
                                                echo "<td>" . htmlspecialchars($count) . "</td>";
                                            }
                                            echo "</tr>";

                                            // Third Row: Total Quantity
                                            echo "<tr>";
                                            foreach ($all_statuses as $status) {
                                                $quantity_sum = isset($quantity_sums[$status]) ? $quantity_sums[$status] : 0;
                                                echo "<td>" . htmlspecialchars($quantity_sum) . "</td>";
                                            }
                                            echo "</tr>";

                                            // New Row: Total Order Count (only if 'All' is selected)
                                            if (!$single_status_selected || $order_status === 'All') {
                                                echo "<tr>";
                                                echo "<td colspan='" . (count($all_statuses)) . "'><b>Total Order Count: " . htmlspecialchars($total_order_count) . "</b></td>";
                                                echo "</tr>";
                                            }
                                            ?>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <?php
                        $today = date('Y-m-d'); // format: YYYY-MM-DD
                        ?>
                        <div class="card-footer text-center">
                            <a href="activity_report.php?from_date=<?= $today ?>&to_date=<?= $today ?>&sowing_date=&variety_id=&report_type=All" class="text-dark">
                                View Detail
                            </a>
                        </div>
                    </div>
                </div>


            </div>
            <!-- /.row -->






        </div>


    </section>
    <style>
        /* ----------- GLOBAL PAGE PADDING ----------- */
        .content .container-fluid {
            padding-left: 40px;
            padding-right: 40px;
        }

        @media (max-width: 991px) {

            /* Tablets */
            .content .container-fluid {
                padding-left: 30px;
                padding-right: 30px;
            }
        }

        @media (max-width: 767px) {

            /* Mobiles */
            .content .container-fluid {
                padding-left: 15px;
                padding-right: 15px;
            }
        }

        /* ----------- IMPROVE CARD LOOK ----------- */
        .card {
            border-radius: 16px !important;
            overflow: hidden;
            box-shadow: 0px 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .widget-user-header {
            padding-top: 25px !important;
            padding-bottom: 25px !important;
        }

        /* ----------- SPACING FOR TOP STATS ----------- */
        .widget-user {
            margin-bottom: 35px;
        }

        .widget-user .img-circle {
            border: 3px solid #fff;
        }

        /* ----------- CENTER SUMMARY TABLE ----------- */
        .summary {
            margin: 0 auto;
            width: 95%;
        }

        .summary th,
        .summary td {
            text-align: center;
            padding: 10px;
            font-size: 14px;
        }

        /* ----------- TABLE RESPONSIVE PADDING ----------- */
        @media (max-width: 991px) {
            .summary {
                width: 100%;
            }

            .summary th,
            .summary td {
                font-size: 13px;
                padding: 8px;
            }
        }

        @media (max-width: 767px) {

            .summary th,
            .summary td {
                font-size: 12px;
                padding: 6px;
            }
        }

        /* ----------- CENTER PAGE TITLE ----------- */
        .card-title {
            font-weight: 600;
            font-size: 20px;
        }
    </style>