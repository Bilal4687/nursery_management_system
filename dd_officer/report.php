<?php
$current_page = "Dispatched & Delivered Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?><style>
    @media print {

        /* Hide DataTables components */
        .dataTables_filter,
        .dataTables_paginate,
        .dataTables_info,
        .dataTables_length,
        .dataTables_sorting {
            display: none;
        }

        /* Hide buttons or actions not needed for print */
        #filterForm,
        #printButton {
            display: none;
        }

        /* Adjust table styles for print */
        table.dataTable {
            border-collapse: collapse;
            width: 100%;
        }

        table.dataTable th,
        table.dataTable td {
            padding: 2px;
            text-align: center;
            border: 1px solid #ddd;
            font-size: 12px;
        }

        table.dataTable th {
            background-color: #f4f4f4;
        }

        table.dataTable tfoot th {
            font-weight: bold;
        }

        /* Remove this rule to show the Order Status column */

        /* table.dataTable th:nth-child(9),
    table.dataTable td:nth-child(9) {
        display: none;
    } */

    }
</style>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-12">
                    <h1 class="m-0 text-center"><b>Dispatched & Delivered Report</b></h1>
                </div>
                <!-- <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                            <li class="breadcrumb-item active">Growing Sorting Report</li>
                        </ol>
                    </div> -->
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body table-responsive">
                            <form id="filterForm" method="GET" action="">
                                <div class="row mb-3 align-items-center">
                                    <div class="col-md-2">
                                        <label for="from_date">From Date</label>
                                        <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="to_date">To Date</label>
                                        <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                    </div>

                                    <div class="col-md-2">
                                        <label for="variety_name">Variety Name</label>
                                        <select name="variety_name" id="variety_name" class="form-control select2">
                                            <?php
                                            $sql_for_item_names = "SELECT DISTINCT im.item_id, im.item_name
                                                FROM order_items oi
                                                JOIN items_master im ON oi.item_id = im.item_id
                                                ORDER BY im.item_name";

                                            $result_for_item_names = $conn->query($sql_for_item_names);

                                            if ($result_for_item_names->num_rows > 0) {
                                                echo '<option value="">Select Variety Name</option>';
                                                while ($row_for_item_names = $result_for_item_names->fetch_assoc()) {
                                                    // Check if this item_id matches the selected variety_name from the URL
                                                    $selected = (isset($_GET['variety_name']) && $_GET['variety_name'] == $row_for_item_names['item_id']) ? 'selected' : '';
                                                    echo '<option value="' . $row_for_item_names['item_id'] . '" ' . $selected . '>' . $row_for_item_names['item_name'] . '</option>';
                                                }
                                            } else {
                                                echo '<option value="">No items available</option>';
                                            }
                                            ?>
                                        </select>

                                    </div>

                                    <div class="col-md-2">
                                        <label for="lot_status">Status</label>
                                        <select name="lot_status" id="lot_status" class="custom-select">
                                            <option selected disabled value="Select">Select</option>
                                            <option value="All" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All') ? 'selected' : '' ?>>All</option>
                                            <option value="Order" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Order') ? 'selected' : '' ?>>Order</option>
                                            <option value="Delivered" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
                                            <option value="Dispatched" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Dispatched') ? 'selected' : '' ?>>Dispatched</option>
                                        </select>
                                    </div>

                                    <div class="col-xxl-3 col-md-6" style="margin-top: 30px;">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Apply Filter</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                            </div>
                                            <div class="col-md-4">
                                                <a href="report.php"><button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button></a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            <!-- Common Section Started  -->
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Filtered Orders Card for lot_gcs -->
                                    <!-- Shifted Summary Started  -->
                                    <div class="col-md-12 mb-3">
                                        <div class="d-flex justify-content-center align-items-center">
                                            <div class="d-flex align-items-center">
                                                <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                                <div class="text-center">
                                                    <h3 style="margin: 0;">
                                                        <b>Dispatched & Delivered Report</b>
                                                    </h3>
                                                    <h6 style="margin: 0;">
                                                        <?php
                                                        if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
                                                            echo '(from ' . date('d-M-Y', strtotime($_GET['from_date'])) . ' to ' . date('d-M-Y', strtotime($_GET['to_date'])) . ')';
                                                        } else if (isset($_GET['order_status']) && !empty($_GET['order_status']) && $_GET['order_status'] != 'All') {
                                                            echo '(' . htmlspecialchars($_GET['order_status']) . ')';
                                                        }
                                                        ?>
                                                    </h6>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
            <!-- Common Section Ended  -->
            <!-- ShiftedStatus Table  -->

            <div class="row">
                <div class="col-md-12">
                    <div class="card">

                        <?php

                        if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Order') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                        ?>

                            <div class="card-body">
                                <h3 class="h5"><b>Order List</b></h3>
                                <div class="table-responsive">
                                    <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="OrdersTableReport">
                                        <thead>
                                            <!-- Additional row for Total Trays -->
                                            <!-- <tr>
                                                            <th  colspan="4"></th>
                                                            <th style="text-align:left; font-weight:bold;">Total Trays: <span class="ml-3" id="totalTraysTopValue"></span></th>
                                                            <th colspan="3"></th>
                                                        </tr> -->
                                            <!-- Header row -->
                                            <tr>
                                                <th>Id</th>
                                                <th>Date</th>
                                                <th>Customer Name</th>
                                                <th>Mobile</th>
                                                <th>Address</th>
                                                <th>Variety Name</th>
                                                <th>Qty</th>
                                                <th>Rate</th>
                                                <!-- <th>Adv Payment</th> -->
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $sv_sr_no = 1;

                                            // Define base conditions: not Delivered, not Cancelled, and not a Buffer Order
                                            $where_conditions = ["o.order_status != 'Completed'", "o.order_status != 'Delivered'", "o.order_status != 'Cancelled'", "o.customer_name != 'Buffer Order'"];

                                            // Check if filters are applied for date range and lot status
                                            if (isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select')) {

                                                // Filter for from_date
                                                if (!empty($_GET['from_date'])) {
                                                    $from_date = $_GET['from_date'];
                                                    $where_conditions[] = "o.updated_at >= '$from_date 00:00:00'"; // Start of the day
                                                }

                                                // Filter for to_date
                                                if (!empty($_GET['to_date'])) {
                                                    $to_date = $_GET['to_date'];
                                                    $where_conditions[] = "o.updated_at <= '$to_date 23:59:59'"; // End of the day
                                                }

                                                // Combine where conditions
                                                $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);

                                                // SQL Query
                                                $sql = "SELECT o.order_id, o.updated_at AS order_date, o.customer_name, o.customer_address, o.customer_mobile, 
                                                                            o.advance_payment, o.order_status, oi.item_id, oi.quantity, oi.Price, im.item_name
                                                                    FROM orders o
                                                                    LEFT JOIN order_items oi ON o.order_id = oi.order_id
                                                                    LEFT JOIN items_master im ON oi.item_id = im.item_id
                                                                    $where_sql
                                                                    ORDER BY o.updated_at DESC"; // Order by updated_at

                                                // Execute query
                                                $result = $conn->query($sql);
                                                $totalDispatchCount = 0;

                                                // Display results if available
                                                if ($result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        $totalDispatchCount += $row['quantity'];
                                            ?>
                                                        <tr>
                                                            <td><?= 'ARV' . $row['order_id'] ?></td>
                                                            <td><?= date('d-M-Y', strtotime($row['order_date'])) ?></td> <!-- Format updated_at for display -->
                                                            <td><?= $row['customer_name'] ?></td>
                                                            <td><?= $row['customer_mobile'] ?></td>
                                                            <td>
                                                                <?php
                                                                // Split and display first part of address
                                                                $addressParts = explode(',', $row['customer_address']);
                                                                $firstPart = trim($addressParts[0]);
                                                                echo $firstPart;
                                                                ?>
                                                            </td>
                                                            <td><?= $row['item_name'] ?></td>
                                                            <td><?= $row['quantity'] ?></td>
                                                            <td><?= $row['Price'] ?></td>
                                                            <td>
                                                                <?php
                                                                // Order status badge
                                                                $status = $row['order_status'];
                                                                $badge_class = '';
                                                                $badge_style = '';
                                                                switch ($status) {
                                                                    case 'New Order':
                                                                        $badge_class = 'badge-primary';
                                                                        break;
                                                                    case 'Processing-S&G':
                                                                        $badge_style = 'background-color : #f6de4b;';
                                                                        break;
                                                                    case 'Processing-G&C':
                                                                        $badge_style = 'background-color : #ffa213;';
                                                                        break;
                                                                    case 'Dispatched':
                                                                        $badge_style = 'background-color : #97E7E5;';
                                                                        break;
                                                                    case 'Delivered':
                                                                        $badge_class = 'badge-success';
                                                                        break;
                                                                    case 'Completed':
                                                                        $badge_style = 'background-color : #7ED348; color : white;';
                                                                        break;
                                                                    case 'Cancelled':
                                                                        $badge_class = 'badge-danger';
                                                                        break;
                                                                    default:
                                                                        $badge_class = 'badge-light';
                                                                        break;
                                                                }
                                                                ?>
                                                                <span class="badge <?= $badge_class ?>" style="<?php echo $badge_style ?>"><?= $status ?></span>
                                                            </td>
                                                        </tr>
                                            <?php
                                                    }
                                                } else {
                                                    // If no results found
                                                    echo "<tr><td colspan='10'>No data found</td></tr>";
                                                }
                                            } else {
                                                // No filters applied
                                                echo "<tr><td colspan='8'>Please apply filters to see the Lots list.</td></tr>";
                                            }
                                            ?>
                                        </tbody>

                                        <tfoot>
                                            <tr>
                                                <th colspan="6" style="text-align:right">Total Trays:</th>
                                                <th id="totalTrays"></th>
                                                <th colspan="2"></th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                    </div>
                </div>

            <?php

                        }

            ?>
            <div class="col-md-12">

                <div class="card">


                    <?php

                    if (isset($_GET['variety_name']) && !empty($_GET['variety_name'])) {


                    ?>

                        <div class="card-body">
                            <h3 class="h5"><b>Order List</b></h3>
                            <div class="table-responsive">
                                <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="OrdersTableReportWithVariety">
                                    <thead>
                                        <!-- Header row -->
                                        <?php
                                        // Initialize where conditions array
                                        $where_conditions = [];

                                        // Exclude 'Delivered' status
                                        $where_conditions = ["o.order_status != 'Delivered'", "o.order_status != 'Cancelled'", "o.customer_name != 'Buffer Order'"];

                                        // Add updated_at range filter if provided
                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                            $from_date = $_GET['from_date'];
                                            $where_conditions[] = "o.updated_at >= '$from_date 00:00:00'"; // Start of the day
                                        }

                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                            $to_date = $_GET['to_date'];
                                            $where_conditions[] = "o.updated_at <= '$to_date 23:59:59'"; // End of the day
                                        }

                                        // Add variety name filter if provided
                                        if (isset($_GET['variety_name']) && !empty($_GET['variety_name'])) {
                                            $variety_name = $_GET['variety_name'];
                                            $where_conditions[] = "oi.item_id = '$variety_name'";
                                        }

                                        // Add lot status filter if provided
                                        if (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select') {
                                            $lot_status = $_GET['lot_status'];
                                            if ($lot_status !== 'All') {
                                                $where_conditions[] = "o.order_status = '$lot_status'";
                                            }
                                        }

                                        // Build the WHERE SQL clause
                                        $where_sql = count($where_conditions) > 0 ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

                                        // Prepare the SQL query
                                        $sql = "SELECT o.order_id, o.updated_at AS order_date, o.customer_name, o.advance_payment, o.order_status,
                                                                oi.item_id, oi.quantity, oi.Price, im.item_name
                                                        FROM orders o
                                                        LEFT JOIN order_items oi ON o.order_id = oi.order_id
                                                        LEFT JOIN items_master im ON oi.item_id = im.item_id  
                                                        $where_sql
                                                        ORDER BY o.updated_at DESC"; // Order by updated_at

                                        // Execute the query
                                        $result = $conn->query($sql);
                                        ?>
                                        <tr>
                                            <th>Order Id</th>
                                            <th>Date</th>
                                            <th>Customer Name</th>
                                            <th>Variety Name</th>
                                            <th>Quantity</th>
                                            <th>Rate</th>
                                            <th>Adv Payment</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $total_quantity = 0; // Initialize total quantity counter

                                        // Check if there are any results
                                        if ($result->num_rows > 0) {
                                            // Output the data for each row
                                            while ($row = $result->fetch_assoc()) {
                                                $status = $row['order_status'];
                                                $badge_class = '';

                                                // Assign badge class based on order status
                                                $status = $row['order_status'];
                                                $badge_class = '';
                                                $badge_style = '';
                                                switch ($status) {
                                                    case 'New Order':
                                                        $badge_class = 'badge-primary';
                                                        break;
                                                    case 'Processing-S&G':
                                                        $badge_style = 'background-color : #f6de4b;';
                                                        break;
                                                    case 'Processing-G&C':
                                                        $badge_style = 'background-color : #ffa213;';
                                                        break;
                                                    case 'Dispatched':
                                                        $badge_style = 'background-color : #97E7E5;';
                                                        break;
                                                    case 'Delivered':
                                                        $badge_class = 'badge-success';
                                                        break;
                                                    case 'Completed':
                                                        $badge_style = 'background-color : #7ED348; color : white;';
                                                        break;
                                                    case 'Cancelled':
                                                        $badge_class = 'badge-danger';
                                                        break;
                                                    default:
                                                        $badge_class = 'badge-light';
                                                        break;
                                                }



                                                // Accumulate total quantity
                                                $total_quantity += $row['quantity'];
                                        ?>
                                                <tr>
                                                    <td><?= 'ARV' . $row['order_id'] ?></td>
                                                    <td><?= date('d-M-Y H:i:s', strtotime($row['order_date'])) ?></td> <!-- Format updated_at for display -->
                                                    <td><?= $row['customer_name'] ?></td>
                                                    <td><?= $row['item_name'] ?></td>
                                                    <td><?= $row['quantity'] ?></td>
                                                    <td><?= $row['Price'] ?></td>
                                                    <td><?= $row['advance_payment'] ?></td>
                                                    <td>
                                                        <span class="badge <?= $badge_class ?>" style="<?php echo $badge_style ?>"><?= $status ?></span>
                                                    </td>
                                                </tr>
                                        <?php
                                            }
                                        } else {
                                            echo "<tr><td colspan='8'>No data found</td></tr>";
                                        }
                                        ?>
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="3"></td>
                                            <td colspan=""><b>Total Tray Count:</b></td>
                                            <td colspan=""><?= $total_quantity ?></td>
                                            <td colspan="3"></td>
                                        </tr>
                                    </tfoot>
                                </table>

                            </div>
                        </div>
                </div>

            </div>

        <?php

                    }

        ?>
        <div class="col-md-12">

            <!-- <div class="card"> -->
                <?php

                if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Order') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                ?>

                    <div class="card-body">
                        <h3 class="h5"><b>Completed Order List</b></h3>
                        <div class="table-responsive">
                            <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="CompletedOrdersTableReport">
                                <thead>
                                    <!-- Additional row for Total Trays -->
                                    <!-- <tr>
                                                    <th  colspan="4"></th>
                                                    <th style="text-align:left; font-weight:bold;">Total Trays: <span class="ml-3" id="totalTraysTopValue"></span></th>
                                                    <th colspan="3"></th>
                                                </tr> -->
                                    <!-- Header row -->
                                    <tr>
                                        <th>Id</th>
                                        <th>Date</th>
                                        <th>Customer Name</th>
                                        <th>Mobile</th>
                                        <th>Address</th>
                                        <th>Variety Name</th>
                                        <th>Qty</th>
                                        <th>Rate</th>
                                        <!-- <th>Adv Payment</th> -->
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sv_sr_no = 1;

                                    // Define base conditions: not Delivered, not Cancelled, and not a Buffer Order
                                    $where_conditions = ["o.order_status = 'Completed'", "o.customer_name != 'Buffer Order'"];

                                    // Check if filters are applied for date range and lot status
                                    if (isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select')) {

                                        // Filter for from_date
                                        if (!empty($_GET['from_date'])) {
                                            $from_date = $_GET['from_date'];
                                            $where_conditions[] = "o.updated_at >= '$from_date 00:00:00'"; // Start of the day
                                        }

                                        // Filter for to_date
                                        if (!empty($_GET['to_date'])) {
                                            $to_date = $_GET['to_date'];
                                            $where_conditions[] = "o.updated_at <= '$to_date 23:59:59'"; // End of the day
                                        }

                                        // Combine where conditions
                                        $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);

                                        // SQL Query
                                        $sql = "SELECT o.order_id, o.updated_at AS order_date, o.customer_name, o.customer_address, o.customer_mobile, 
                                        o.advance_payment, o.order_status, oi.item_id, oi.quantity, oi.Price, im.item_name
                                FROM orders o
                                LEFT JOIN order_items oi ON o.order_id = oi.order_id
                                LEFT JOIN items_master im ON oi.item_id = im.item_id
                                $where_sql
                                ORDER BY o.updated_at DESC"; // Order by updated_at

                                        // Execute query
                                        $result = $conn->query($sql);
                                        $totalDispatchCount = 0;

                                        // Display results if available
                                        if ($result->num_rows > 0) {
                                            while ($row = $result->fetch_assoc()) {
                                                $totalDispatchCount += $row['quantity'];
                                    ?>
                                                <tr>
                                                    <td><?= 'ARV' . $row['order_id'] ?></td>
                                                    <td><?= date('d-M-Y', strtotime($row['order_date'])) ?></td> <!-- Format updated_at for display -->
                                                    <td><?= $row['customer_name'] ?></td>
                                                    <td><?= $row['customer_mobile'] ?></td>
                                                    <td>
                                                        <?php
                                                        // Split and display first part of address
                                                        $addressParts = explode(',', $row['customer_address']);
                                                        $firstPart = trim($addressParts[0]);
                                                        echo $firstPart;
                                                        ?>
                                                    </td>
                                                    <td><?= $row['item_name'] ?></td>
                                                    <td><?= $row['quantity'] ?></td>
                                                    <td><?= $row['Price'] ?></td>
                                                    <td>
                                                        <?php
                                                        // Order status badge
                                                        $status = $row['order_status'];
                                                        $badge_class = '';
                                                        $badge_style = '';
                                                        switch ($status) {
                                                            case 'New Order':
                                                                $badge_class = 'badge-primary';
                                                                break;
                                                            case 'Processing-S&G':
                                                                $badge_style = 'background-color : #f6de4b;';
                                                                break;
                                                            case 'Processing-G&C':
                                                                $badge_style = 'background-color : #ffa213;';
                                                                break;
                                                            case 'Dispatched':
                                                                $badge_style = 'background-color : #97E7E5;';
                                                                break;
                                                            case 'Delivered':
                                                                $badge_class = 'badge-success';
                                                                break;
                                                            case 'Completed':
                                                                $badge_style = 'background-color : #7ED348; color : white;';
                                                                break;
                                                            case 'Cancelled':
                                                                $badge_class = 'badge-danger';
                                                                break;
                                                            default:
                                                                $badge_class = 'badge-light';
                                                                break;
                                                        }
                                                        ?>
                                                        <span class="badge <?= $badge_class ?>" style="<?php echo $badge_style ?>"><?= $status ?></span>
                                                    </td>
                                                </tr>
                                    <?php
                                            }
                                        } else {
                                            // If no results found
                                            echo "<tr><td colspan='10'>No data found</td></tr>";
                                        }
                                    } else {
                                        // No filters applied
                                        echo "<tr><td colspan='8'>Please apply filters to see the Lots list.</td></tr>";
                                    }
                                    ?>
                                </tbody>

                                <tfoot>
                                    <tr>
                                        <th colspan="6" style="text-align:right">Total Trays:</th>
                                        <th id="totalTraysForCompleteOrders"></th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    
            <!-- </div> -->
        </div>

    <?php

                }

    ?>
    <?php

    if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Delivered') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

    ?>



        <div class="card mt-0">
            <div class="card-body">
                <h3 class="h5"><b>Dispatched & Delivery List</b></h3>
                <div class="table-responsive">
                    <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example2">
                        <thead>
                            <tr>
                                <th>Sr no</th>
                                <th>Order Id</th>
                                <th>Customer Name</th>
                                <th>Mobile</th>
                                <th>Address</th>
                                <th>Variety Name</th>
                                <th>Order Qty</th>
                                <th>Tray Qty</th>
                                <th>Price</th>
                                <th>Dispatch Status</th>
                                <th>Transportation</th>
                                <th>Delivery Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $sv_sr_no = 1;
                            // Check if any filter is set
                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                            // Initialize where conditions array
                            $where_conditions = ["o.order_status = 'Delivered' AND customer_name !='Buffer Order'"];

                            if ($filters_applied) {
                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                    $where_conditions[] = "o.updated_at >= '$from_date'";
                                }

                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                    $where_conditions[] = "o.updated_at <= '$to_date'";
                                }

                                $where_sql = '';
                                if (count($where_conditions) > 0) {
                                    $where_sql .= 'WHERE ' . implode(' AND ', $where_conditions);
                                }

                                $sql = "SELECT o.order_id, o.customer_name,o.customer_mobile,o.customer_address, o.delivery_mode, o.order_status, oi.item_id, oi.Price as unitPrice, oi.quantity, oi.item_name, dl.total_alloted_trays, dl.delivery_status
                                                        FROM orders o 
                                                        LEFT JOIN order_items oi ON o.order_id = oi.order_id
                                                        LEFT JOIN delivery dl ON oi.order_id = dl.order_id
                                                        $where_sql";

                                $result = $conn->query($sql);
                                $totalDispatchCount = 0;

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $totalDispatchCount += $row['quantity'];
                            ?>
                                        <tr>
                                            <td><?= $sv_sr_no ?></td>
                                            <td><?= 'ARV' . $row['order_id'] ?></td>
                                            <td><?= $row['customer_name'] ?></td>
                                            <td><?= $row['customer_mobile'] ?></td>
                                            <td>
                                                <?php
                                                // Split and display first part of address
                                                $addressParts = explode(',', $row['customer_address']);
                                                $firstPart = trim($addressParts[0]);
                                                echo $firstPart;
                                                ?>
                                            </td>
                                            <td><?= $row['item_name'] ?></td>
                                            <td><?= $row['quantity'] ?></td>
                                            <td><?= $row['total_alloted_trays'] ?></td>
                                            <td><?= $row['unitPrice'] ?></td>
                                            <td>
                                                <?php
                                                $status = $row['order_status'];
                                                $badge_class = $status == 'Sowing' ? 'badge-success' : 'badge-success'; // Just an example, can be expanded for other statuses
                                                ?>
                                                <span class="badge <?= $badge_class ?>"><?= 'Dispatched' ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                if ($row['delivery_mode'] === 'With Delivery') {
                                                    echo 'जागेवर';  // Display जागव if With Delivery
                                                } elseif ($row['delivery_mode'] === 'Without Delivery') {
                                                    echo 'पोहच';  // Display पहो if Without Delivery
                                                } else {
                                                    echo htmlspecialchars($row['delivery_mode']);  // Fallback to original value
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                $status = $row['order_status'];
                                                $badge_class = $status == 'Pending' ? 'badge-warning' : 'badge-success';
                                                ?>
                                                <span class="badge <?= $badge_class ?>"><?= 'Delivered' ?></span>
                                            </td>
                                        </tr>
                            <?php

                                        $sv_sr_no++;
                                    }
                                    echo "<tr>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td><b>Total</b></td>
                                                        <td><b>$totalDispatchCount</b></td>
                                                        <td></td>
                                                        <td></td>
                                                        <td></td>
                                                    </tr>";
                                } else {
                                    echo "<tr><td colspan='8'>No data found</td></tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>Please apply filters to see the Lots list.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>


    <?php

    }

    ?>
    <?php

    if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Dispatched') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

    ?>


        <div class="card mt-0">
            <div class="card-body">

                <h3 class="h5"><b>Transportation List</b></h3>
                <div class="table-responsive">
                    <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;">
                        <thead>
                            <tr>
                                <th>Order Id</th>
                                <th>Customer Name</th>
                                <th>Address</th>
                                <th>Variety Name</th>
                                <th>Qty </th>
                                <th>Vehicle No</th>
                                <th>Driver Name</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Check if any filter is set
                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                            // Initialize where conditions array for the first query
                            $where_conditions = ["o.order_status = 'Dispatched' OR o.order_status = 'Delivered'"];

                            // Execute the first query to get the list of order_id's
                            $first_query = "SELECT o.order_id 
                                                                FROM orders o 
                                                                LEFT JOIN order_items oi ON o.order_id = oi.order_id 
                                                                LEFT JOIN items_master im ON oi.item_id = im.item_id 
                                                                LEFT JOIN delivery dl ON oi.order_id = dl.order_id 
                                                               where o.order_status = 'Dispatched' OR o.order_status = 'Delivered'";

                            $order_ids = [];
                            $first_result = $conn->query($first_query);

                            if ($first_result->num_rows > 0) {
                                while ($row = $first_result->fetch_assoc()) {
                                    $order_ids[] = $row['order_id'];
                                }
                            }

                            if (!empty($order_ids)) {
                                $order_ids_str = implode(',', $order_ids);
                            } else {
                                $order_ids_str = 'NULL'; // To handle case when no orders are found
                            }

                            // Build the WHERE clause for the second query
                            $where_conditions = ["dl.order_id IN ($order_ids_str)"];
                            // $where_conditions = ["dl.order_id IN ($order_ids_str) AND o.delivery_mode = 'With Delivery'"];

                            if ($filters_applied) {
                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                    $where_conditions[] = "tp.out_date >= '$from_date'";
                                }

                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                    $where_conditions[] = "tp.out_date <= '$to_date'";
                                }

                                $where_sql = '';
                                if (count($where_conditions) > 0) {
                                    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                }

                                $sql = "SELECT dl.order_id, dl.delivery_status, o.customer_name, o.customer_address, 
                                                                            oi.quantity, oi.item_id, im.item_name, tp.driver_name, tp.vehicle_no
                                                                        FROM delivery dl
                                                                        LEFT JOIN orders o ON dl.order_id = o.order_id
                                                                        LEFT JOIN order_items oi ON o.order_id = oi.order_id
                                                                        LEFT JOIN items_master im ON oi.item_id = im.item_id
                                                                        LEFT JOIN transports tp ON o.order_id = tp.order_id
                                                                        $where_sql";

                                $result = $conn->query($sql);
                                $totalProductionCount = 0;

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        // $formatted_order_date = date('d-M-Y', strtotime($row['out_date']));
                                        // $row['out_date'] = $formatted_order_date;
                            ?>
                                        <?php

                                        if ($row['driver_name'] != NULL && $row['vehicle_no'] != NULL) {
                                        ?>
                                            <tr>
                                                <td><?= 'ARV' . $row['order_id'] ?></td>
                                                <td><?= $row['customer_name'] ?></td>
                                                <td><?= $row['customer_address'] ?></td>
                                                <td><?= $row['item_name'] ?></td>
                                                <td><?= $row['quantity'] ?></td>
                                                <td><?= $row['vehicle_no'] ? $row['vehicle_no']  : 'N/A' ?></td>
                                                <td><?= $row['driver_name']  ? $row['driver_name']  : 'N/A' ?></td>

                                                <td>
                                                    <?php
                                                    $status = $row['delivery_status'];
                                                    $badge_class = '';
                                                    if ($status == 'Pending') {
                                                        $badge_class = 'badge-warning';
                                                    } else {
                                                        $badge_class = 'badge-success';
                                                    }
                                                    ?>
                                                    <span class="badge <?= $badge_class ?>"><?= $status ?></span>
                                                </td>
                                            </tr>
                                        <?php
                                        }

                                        ?>
                            <?php
                                    }
                                } else {
                                    echo "<tr><td colspan='10'>No data found</td></tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>Please apply filters to see the Lots list.</td></tr>";
                            }
                            ?>
                        </tbody>


                    </table>
                </div>
            </div>
        </div>



    <?php

    }

    ?>



























    <!-- Delivered Report Started -->
    <?php

    if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Delivered1') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All1')) {

    ?>
        <div class="card mt-0">
            <div class="card-body">

                <h3 class="h5"><b>Delivery List</b></h3>
                <div class="table-responsive">
                    <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;">
                        <thead>
                            <tr>
                                <th>Order Id</th>
                                <th>Customer Name</th>
                                <th>Variety Name</th>
                                <th>Deriver Name</th>
                                <th>Vehicle Number</th>
                                <th>Total Tray</th>
                                <th>Entry Reading</th>
                                <th>Platform No</th>
                                <th>Delivery Charges</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // $sv_sr_no = 1;
                            // Check if any filter is set
                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                            // Initialize where conditions array
                            // $or_conditions = [" (gcs.lot_status = 'Growing Done' OR gcs.lot_status = 'Growing In Progress' OR gcsw.phase = 'Growing & Caring') "];
                            $where_conditions = ["dl.delivery_status = 'Delivered' OR dl.delivery_status = 'Pending'"];

                            if ($filters_applied) {
                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                    $where_conditions[] = "tp.out_date >= '$from_date'";
                                }

                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                    $where_conditions[] = "tp.out_date <= '$to_date'";
                                }

                                $where_sql = '';
                                if (count($where_conditions) > 0) {
                                    // $where_sql = 'WHERE ' . implode(' OR ', $where_conditions);
                                    $where_sql .= 'WHERE ' . implode(' AND ', $where_conditions);
                                }

                                $sql = "SELECT dl.delivery_id, dl.order_id, dl.lot_nos, dl.total_alloted_trays, dl.delivery_date, dl.delivery_status, tp.driver_name, tp.vehicle_no, tp.entry_reading, tp.exit_reading, tp.platform_no, tp.delivery_charges, tp.out_date, oi.item_id, oi.order_id, im.item_name, o.order_id , o.customer_name
                                                                                FROM delivery dl 
                                                                                LEFT JOIN transports tp ON dl.order_id = tp.order_id 
                                                                                LEFT JOIN order_items oi ON dl.order_id = oi.order_id 
                                                                                LEFT JOIN items_master im ON oi.item_id = im.item_id 
                                                                                LEFT JOIN orders o ON dl.order_id = o.order_id 
                                                                             $where_sql;";

                                $result = $conn->query($sql);
                                $totalProductionCount = 0;

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {

                                        $formatted_order_date = date('d-M-Y', strtotime($row['out_date']));
                                        $row['out_date'] = $formatted_order_date;
                                        // $totalProductionCount += $row['tray_quantity_requested'] * $row['variation_value'];
                            ?>
                                        <tr>
                                            <td><?= 'ARV' . $row['order_id'] ?></td>
                                            <td><?= $row['customer_name'] ?></td>
                                            <td><?= $row['item_name'] ?></td>
                                            <td><?= $row['driver_name'] ? $row['driver_name'] : 'N/A' ?></td>
                                            <td><?= $row['vehicle_no'] ? $row['vehicle_no'] : 'N/A' ?></td>
                                            <td><?= $row['total_alloted_trays'] ?></td>
                                            <td><?= $row['entry_reading'] ? $row['entry_reading'] : 'N/A' ?></td>
                                            <td><?= $row['platform_no'] ? $row['platform_no'] : 'N/A' ?></td>
                                            <td><?= $row['delivery_charges'] ? $row['delivery_charges'] : 'N/A' ?></td>

                                            <td>
                                                <?php
                                                $status = $row['delivery_status'];

                                                $badge_class = '';
                                                if ($status == 'Delivered') {
                                                    $badge_class = 'badge-success';
                                                } else {
                                                    $badge_class = 'badge-secondary';
                                                }
                                                ?>
                                                <span class="badge <?= $badge_class ?>"><?= $status ?></span>

                                            </td>
                                        </tr>

                            <?php

                                    }
                                    // echo "<tr>
                                    //     <td></td>
                                    //     <td></td>
                                    //     <td></td>
                                    //     <td></td>
                                    //     <td></td>
                                    //     <td></td>
                                    //     <td></td>
                                    //     <td><b>Total</b></td>
                                    //     <td><b>$totalProductionCount<b></td>
                                    //     <td></td>


                                    // </tr>";
                                } else {
                                    echo "<tr><td colspan='10'>No data found</td></tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>Please apply filters to see the Lots list.</td></tr>";
                            }
                            ?>
                        </tbody>

                    </table>
                </div>
            </div>
        </div>




    <?php

    }

    ?>
    <!-- Delivered Report Ended  -->

            </div>

            <!-- /.card-body -->

        </div>
</div>
</section>


</div>


<?php require('includes/footer.php'); ?>



<script>
    $(document).ready(function() {
        $('#reservation').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

        $('#sowing_date').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });
    });
</script>

<script>
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });
</script>
<script>
    $(document).ready(function() {
        var table = $('#OrdersTableReport').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            "order": [
                [0, "desc"]
            ],
            "pageLength": 100,
            "footerCallback": function(row, data, start, end, display) {
                var api = this.api();

                // Remove formatting to get integer data for summation
                var intVal = function(i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
                };

                // Calculate total trays for the current page
                var totalTrays = api
                    .column(6, {
                        page: 'current'
                    }) // Assuming the Quantity column is the 5th column (index 4)
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Update the footer and the top "Total Trays" display
                $('#totalTrays').html('<strong>' + totalTrays + '</strong>');
                $('#totalTraysTopValue').html(totalTrays);
            }
        });

        // Trigger footerCallback on initial load
        table.draw();


        var CompletedOrdersTableReport = $('#CompletedOrdersTableReport').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            "order": [
                [0, "desc"]
            ],
            "pageLength": 100,
            "footerCallback": function(row, data, start, end, display) {
                var api = this.api();

                // Remove formatting to get integer data for summation
                var intVal = function(i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
                };

                // Calculate total trays for the current page
                var totalTraysForCompleteOrders = api
                    .column(6, {
                        page: 'current'
                    }) // Assuming the Quantity column is the 5th column (index 4)
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Update the footer and the top "Total Trays" display
                $('#totalTraysForCompleteOrders').html('<strong>' + totalTraysForCompleteOrders + '</strong>');
                $('#totalTraysTopValue').html(totalTraysForCompleteOrders);
            }
        });

        // Trigger footerCallback on initial load
        CompletedOrdersTableReport.draw();


        var tableOrdersTableReportWithVariety = $('#OrdersTableReportWithVariety').DataTable({
            "paging": true,
            "lengthChange": true,
            "searching": true,
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": false,
            "order": [
                [0, "desc"]
            ],
            "pageLength": 100,
            "footerCallback": function(row, data, start, end, display) {
                var api = this.api();

                // Remove formatting to get integer data for summation
                var intVal = function(i) {
                    return typeof i === 'string' ?
                        i.replace(/[\$,]/g, '') * 1 :
                        typeof i === 'number' ?
                        i : 0;
                };

                // Calculate total trays for the current page
                var totalTrays = api
                    .column(6, {
                        page: 'current'
                    }) // Assuming the Quantity column is the 5th column (index 4)
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);

                // Update the footer and the top "Total Trays" display
                $('#totalTrays').html('<strong>' + totalTrays + '</strong>');
                $('#totalTraysTopValue').html(totalTrays);
            }
        });

        // Trigger footerCallback on initial load
        tableOrdersTableReportWithVariety.draw();
    });
    document.addEventListener('DOMContentLoaded', function() {
        const varietyNameSelect = document.getElementById('variety_name');
        const lotStatusSelect = document.getElementById('lot_status');

        // Function to get URL parameter by name
        function getUrlParameter(name) {
            const regex = new RegExp('[?&]' + name + '=([^&#]*)');
            const results = regex.exec(window.location.href);
            return results === null ? '' : decodeURIComponent(results[1].replace(/\+/g, ' '));
        }

        // Check URL for variety_name parameter and disable lot_status if found
        const varietyNameFromUrl = getUrlParameter('variety_name');
        if (varietyNameFromUrl) {
            lotStatusSelect.disabled = true;
        }

        // Check URL for lot_status parameter and disable variety_name if needed
        const lotStatusFromUrl = getUrlParameter('lot_status');
        if (lotStatusFromUrl && lotStatusFromUrl !== 'Select') {
            varietyNameSelect.disabled = true;
        }

        varietyNameSelect.addEventListener('change', function() {
            if (varietyNameSelect.value !== "") {
                lotStatusSelect.disabled = true;
            } else {
                lotStatusSelect.disabled = false;
            }
        });

        lotStatusSelect.addEventListener('change', function() {
            if (lotStatusSelect.value !== "Select") {
                varietyNameSelect.disabled = true;
            } else {
                varietyNameSelect.disabled = false;
            }
        });
    });
</script>