<?php
$current_page = "Activity Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?>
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

    @media print {

        #filterForm,
        .action-column,
        .dataTables_length,
        .dataTables_filter,
        .dataTables_paginate,
        .dataTables_info {
            display: none;
        }

        .table-sm {
            font-size: 13px !important;
        }

        /* Ensure the table is centered on the page */
        table {
            margin: 0 auto;
            text-align: center;
        }


    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Orders Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Orders Report</li>
                    </ol>
                </div>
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
                                <div class="row mb-3">
                                    <div class="col-md-2">
                                        <label for="from_date">From Date</label>
                                        <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="to_date">To Date</label>
                                        <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="sowing_date_filter">Sowing Date</label>
                                        <input type="date" id="sowing_date_filter" name="sowing_date" class="form-control" value="<?= isset($_GET['sowing_date']) ? $_GET['sowing_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-2">
                                        <label for="variety_id">Variety Name</label>
                                        <select name="variety_id" id="variety_id" class="form-control select2">
                                            <?php
                                            $sql_for_item_names = "SELECT DISTINCT im.item_id, im.item_name
                                            FROM order_items oi
                                            JOIN items_master im ON oi.item_id = im.item_id
                                            GROUP BY im.item_name ORDER BY im.item_name";


                                            $result_for_item_names = $conn->query($sql_for_item_names);

                                            if ($result_for_item_names->num_rows > 0) {
                                                echo '<option value="">All</option>';
                                                while ($row_for_item_names = $result_for_item_names->fetch_assoc()) {
                                                    // Check if this item_name matches the selected variety_id from the URL
                                                    $selected = (isset($_GET['variety_id']) && $_GET['variety_id'] == $row_for_item_names['item_name']) ? 'selected' : '';
                                                    echo '<option value="' . $row_for_item_names['item_name'] . '" ' . $selected . '>' . $row_for_item_names['item_name'] . '</option>';
                                                }
                                            } else {
                                                echo '<option value="">No items available</option>';
                                            }
                                            ?>
                                        </select>

                                    </div>
                                    <!-- <div class="col-md-3">
                                            <label for="order_status">Order Status</label>
                                            <select name="order_status" id="order_status" class="custom-select">
                                                <option selected disabled value="Select">Select</option>
                                                <option value="All" <?= (!isset($_GET['order_status']) || $_GET['order_status'] == 'All') ? 'selected' : '' ?>>All</option>
                                                <option value="New Order" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'New Order') ? 'selected' : '' ?>>New Order</option>
                                                <option value="Processing-S&G" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Processing-S&G') ? 'selected' : '' ?>>Processing-S&G</option>
                                                <option value="Processing-G&C" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Processing-G&C') ? 'selected' : '' ?>>Processing-G&C</option>
                                                <option value="Dispatched" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Dispatched') ? 'selected' : '' ?>>Dispatched</option>
                                                <option value="Delivered" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
                                                <option value="Billed" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Billed') ? 'selected' : '' ?>>Billed</option>
                                                <option value="Completed" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Completed') ? 'selected' : '' ?>>Completed</option>
                                                <option value="Cancelled" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                                            </select>
                                        </div> -->

                                    <div class="col-md-3 d-flex align-items-end mb-1">
                                        <div class="row w-100">
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-sm btn-secondary" style="width: 100%;">Apply Filter</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button" id="clearButton" class="btn btn-sm btn-danger" style="width: 100%;">Clear</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button id="printButton" class="btn btn-sm btn-primary" style="width: 100%; background-color: #17a2b8 !important;">Print Report</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <!-- Filtered Orders Card -->
                                <div class="card mb-3">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                            <div class="text-center">
                                                <h3 style="margin: 0;">
                                                    <b>Activity Summary</b>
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
                                                    $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || $single_status_selected || isset($_GET['variety_id']) || isset($_GET['sowing_date']);

                                                    if ($filters_applied) {
                                                        $where_conditions_count = [];
                                                        $params = [];

                                                        // Check if from_date is set and not empty
                                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                            $from_date = $_GET['from_date'];
                                                            // Convert from_date to DATETIME for comparison with updated_at
                                                            $where_conditions_count[] = "o.updated_at >= ?";
                                                            $params[] = $from_date . ' 00:00:00'; // Adding time part to match DATETIME
                                                        }

                                                        // Check if to_date is set and not empty
                                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                            $to_date = $_GET['to_date'];
                                                            // Convert to_date to DATETIME for comparison with updated_at
                                                            $where_conditions_count[] = "o.updated_at <= ?";
                                                            $params[] = $to_date . ' 23:59:59'; // Adding time part to match end of day
                                                        }

                                                        // Check if a single status is selected
                                                        if ($single_status_selected) {
                                                            $order_status = $_GET['order_status'];
                                                            $where_conditions_count[] = "o.order_status = ?";
                                                            $params[] = $order_status;
                                                        }

                                                        // Check if variety_id is set (for filtering by variety/item name)
                                                        if (isset($_GET['variety_id']) && !empty($_GET['variety_id'])) {
                                                            $variety_id = $_GET['variety_id'];
                                                            $where_conditions_count[] = "oi.item_name = ?"; // Filter by item_name (variety)
                                                            $params[] = $variety_id;
                                                        }
                                                        // Check if sowing_date is set (for filtering by variety/item name)
                                                        if (isset($_GET['sowing_date']) && !empty($_GET['sowing_date'])) {
                                                            $sowing_date = $_GET['sowing_date'];
                                                            $where_conditions_count[] = "o.sowing_date = ?"; // Filter by item_name (variety)
                                                            $params[] = $sowing_date;
                                                        }
                                                        // Exclude "Done" status from the query
                                                        $where_conditions_count[] = "o.order_status != 'Done'";

                                                        // Build WHERE clause
                                                        $where_sql_count = '';
                                                        if (count($where_conditions_count) > 0) {
                                                              $where_sql_count = 'WHERE ' . implode(' AND ', $where_conditions_count);
                                                        }

                                                        // SQL query to get order counts and total quantities
                                                        // SQL query to get order counts and total quantities
                                                           $order_status_sql = "SELECT o.order_status,
                                                                    COUNT(*) AS order_count, 
                                                                    SUM(oi.quantity) AS total_quantity 
                                                            FROM orders o 
                                                            LEFT JOIN order_items oi ON o.order_id = oi.order_id 
                                                            LEFT JOIN items_master im ON oi.item_id = im.item_id
                                                            $where_sql_count 
                                                            GROUP BY order_status";

                                                        $stmt = $conn->prepare($order_status_sql);

                                                        if ($stmt === false) {
                                                            die('Prepare failed: ' . htmlspecialchars($conn->error));
                                                        }

                                                        // Bind parameters if any
                                                        if (!empty($params)) {
                                                            $types = str_repeat('s', count($params));
                                                            $stmt->bind_param($types, ...$params);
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
                                                            // if ($status === 'Inprogress') {
                                                            //     // Combine counts for Processing-S&G and Processing-G&C
                                                            //     $count = isset($order_counts['Inprogress']) ? $order_counts['Inprogress'] : 0;
                                                            //     echo "<td>" . htmlspecialchars($count) . "</td>";
                                                            // } else {
                                                            $count = isset($order_counts[$status]) ? $order_counts[$status] : 0;
                                                            echo "<td>" . htmlspecialchars($count) . "</td>";
                                                            // }
                                                        }
                                                        echo "</tr>";

                                                        // Third Row: Total Quantity
                                                        echo "<tr>";
                                                        foreach ($all_statuses as $status) {
                                                            // if ($status === 'Inprogress') {
                                                            //     // Combine quantities for Processing-S&G and Processing-G&C
                                                            //     $quantity_sum = isset($quantity_sums['Inprogress']) ? $quantity_sums['Inprogress'] : 0;
                                                            //     echo "<td>" . htmlspecialchars($quantity_sum) . "</td>";
                                                            // } else {
                                                            $quantity_sum = isset($quantity_sums[$status]) ? $quantity_sums[$status] : 0;
                                                            echo "<td>" . htmlspecialchars($quantity_sum) . "</td>";
                                                            // }
                                                        }
                                                        echo "</tr>";

                                                        // New Row: Total Order Count (only if 'All' is selected)
                                                        if (!$single_status_selected || $order_status === 'All') {
                                                            echo "<tr>";
                                                            echo "<td colspan='" . (count($all_statuses)) . "'><b>Total Order Count: " . htmlspecialchars($total_order_count) . "</b></td>";
                                                            echo "</tr>";
                                                              echo "<tr>";
                                                              echo "<td colspan='" . (count($all_statuses)) . "'><b>Total Order Count: " . htmlspecialchars($total_quantity) . "</b></td>";
                                                              echo "</tr>";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='" . (count($all_statuses)) . "'>Please apply filters to see the data.</td></tr>";
                                                    }
                                                    ?>
                                                </tr>
                                            </tbody>

                                        </table>

                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>


                    <div class="row">
                        <div class="col-md-12">
                            <!-- Order List Card -->
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h3 style="text-align: center;"><b>Activity List & Detail</b></h3>
                                    <div class="table-responsive">
                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="ActivityTable">
                                            <thead>
                                                <tr>
                                                    <th style="display: none;">Sr no</th>
                                                    <th>Sr no</th>
                                                    <th>Order ID</th>
                                                    <th>Order Date</th>
                                                    <th>Customer Name</th>
                                                    <!-- <th>Mobile No</th> -->
                                                    <!-- <th>Customer Address</th> -->
                                                    <th>Variety Name</th>
                                                    <th>Quantity</th>
                                                    <th>Sowing Date</th>
                                                    <th>Order Status</th>
                                                    <th>Delivery Date</th>
                                                    <th class="action-column">Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Check if any filter is set
                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['order_status']) || isset($_GET['variety_id']) || isset($_GET['sowing_date']) && $_GET['order_status'] != 'Select');

                                                if ($filters_applied) {
                                                    $where_conditions = [];

                                                    // Check if from_date is set and not empty
                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                        $from_date = $_GET['from_date'];
                                                        // Use updated_at for filtering
                                                        $where_conditions[] = "o.updated_at >= '$from_date 00:00:00'"; // Add time part for TIMESTAMP
                                                    }

                                                    // Check if to_date is set and not empty
                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                        $to_date = $_GET['to_date'];
                                                        // Use updated_at for filtering
                                                        $where_conditions[] = "o.updated_at <= '$to_date 23:59:59'"; // Add time part for end of the day
                                                    }

                                                    // Check if variety_id is set (for filtering by variety/item name)
                                                    if (isset($_GET['variety_id']) && !empty($_GET['variety_id'])) {
                                                        $variety_id = $_GET['variety_id'];
                                                        $where_conditions[] = "oi.item_name = '$variety_id'"; // Filter by item_name (variety)
                                                    }
                                                    // Check if sowing_date is set (for filtering by variety/item name)
                                                    if (isset($_GET['sowing_date']) && !empty($_GET['sowing_date'])) {
                                                        $sowing_date = $_GET['sowing_date'];
                                                        $where_conditions[] = "o.sowing_date = '$sowing_date'"; // Filter by item_name (variety)
                                                    }

                                                    // Check if a specific order status is selected
                                                    if (isset($_GET['order_status']) && $_GET['order_status'] != 'All') {
                                                        $order_status = $_GET['order_status'];
                                                        $where_conditions[] = "o.order_status = '$order_status'";
                                                    }

                                                    $where_sql = '';
                                                    if (count($where_conditions) > 0) {
                                                        $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                    }

                                                     $sql = "SELECT 
                                                                            o.order_id, 
                                                                            o.order_date, 
                                                                            o.updated_at,  -- Changed from order_date to updated_at
                                                                            o.customer_name, 
                                                                            o.customer_address, 
                                                                            o.sowing_date, 
                                                                            o.delivery_date, 
                                                                            o.order_status,
                                                                            oi.quantity,
                                                                            im.item_name,
                                                                            ic.category_name
                                                                        FROM 
                                                                            orders o
                                                                        INNER JOIN 
                                                                            order_items oi ON o.order_id = oi.order_id
                                                                        INNER JOIN 
                                                                            items_master im ON oi.item_id = im.item_id
                                                                        INNER JOIN 
                                                                            items_categories ic ON im.category_id = ic.category_id
                                                                        $where_sql";

                                                    $result = $conn->query($sql);

                                                    // Check if there are any rows returned
                                                    if ($result->num_rows > 0) {
                                                        // Output data of each row
                                                        $sr_no = 1;
                                                        while ($row = $result->fetch_assoc()) {
                                                            // Convert updated_at format
                                                            $formatted_order_date = date('d-M-Y', strtotime($row['updated_at']));
                                                            $row['updated_at'] = $formatted_order_date;

                                                            // Convert delivery_date format
                                                            $delivery_date_range = $row['delivery_date'];
                                                            $delivery_dates = explode(" - ", $delivery_date_range);
                                                            $formatted_delivery_dates = [];
                                                            foreach ($delivery_dates as $date) {
                                                                $formatted_delivery_dates[] = date('d-M-Y', strtotime($date));
                                                            }
                                                            $formatted_delivery_date_range = implode(" - ", $formatted_delivery_dates);
                                                            $row['delivery_date'] = $formatted_delivery_date_range;

                                                            // Convert sowing_date format
                                                            $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                            $row['sowing_date'] = $formatted_sowing_date;
                                                            $formatted_order_date = date('d-M-Y', strtotime($row['order_date']));
                                                            $row['order_date'] = $formatted_order_date;
                                                ?>
                                                            <tr>
                                                                
                                                                <td style="display: none;"><?= $row['quantity'] ?></td>
                                                                <td><?= $sr_no ?></td>
                                                                <td><?= 'ARV' . $row['order_id'] ?></td>
                                                                <td><?= $row['order_date'] ?></td> <!-- Updated to display updated_at -->
                                                                <td><?= $row['customer_name'] ?></td>
                                                                <td><?= $row['item_name'] ?></td>
                                                                <td><?= $row['quantity'] ?></td>
                                                                <td><?= $row['sowing_date'] ?></td>
                                                                <td>
                                                                    <?php
                                                                    $status = $row['order_status'];
                                                                    $badge_class = '';
                                                                    $style = ''; // Variable to hold inline styles

                                                                    switch ($status) {
                                                                        case 'New Order':
                                                                            $style = 'background-color: #007bff; color: white;'; // Blue background
                                                                            break;
                                                                        case 'Processing-S&G':
                                                                            $style = 'background-color: #f6de4b; color: black;'; // Yellow background
                                                                            break;
                                                                        case 'Processing-G&C':
                                                                            $style = 'background-color: #ffa213; color: black;'; // Grey background
                                                                            break;
                                                                        case 'Billed':
                                                                            $style = 'background-color: #17a2b8; color: white;'; // Teal background
                                                                            break;
                                                                        case 'Dispatched':
                                                                            $style = 'background-color: #97E7E5; color: black;'; // Powder blue color
                                                                            break;
                                                                        case 'Delivered':
                                                                            $style = 'background-color: #009DD1; color: white;'; // Green background
                                                                            break;
                                                                        case 'Completed':
                                                                            $style = 'background-color: #7ED348 !important; color: white;'; // Light green color
                                                                            break;
                                                                        case 'Cancelled':
                                                                            $style = 'background-color: #dc3545; color: white;'; // Red background
                                                                            break;
                                                                        default:
                                                                            $style = 'background-color: #f8f9fa; color: black;'; // Light grey background
                                                                            break;
                                                                    }
                                                                    ?>
                                                                    <!-- <span class="badge" style="<?= $style ?>"><?= $status === 'Processing-G&C' || $status === 'Processing-S&G' ? 'Inprogress' : $status ?></span> -->
                                                                    <span class="badge" style="<?= $style ?>"><?= $status ?></span>
                                                                </td>

                                                                <td><?= $row['delivery_date'] ?></td>
                                                                <td class="action-column">
                                                                    <!-- View item -->
                                                                    <a class="btn btn-primary btn-sm rounded-pill order_details" data-toggle="modal" data-target="#order_details_modal" data-orderid="<?= $row['order_id'] ?>">
                                                                        <i class="fa fa-eye fs-18"></i>
                                                                    </a>
                                                                </td>
                                                            </tr>
                                                <?php
                                                            $sr_no++;
                                                        }
                                                    } else {
                                                        // No data found message
                                                        echo "<tr><td colspan='8'>No data found</td></tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='10'>Please apply filters to see the order list.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
                                            <tfoot>
                                                    <tr>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th>Total : </th>
                                                        <th id="quantityTotal"></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                        <th></th>
                                                    </tr>
                                                </tfoot>

                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.card-body -->
            </div>
        </div>
</div>
</div>
</section>
</div>

<?php require('models/add_order_model.php'); ?>
<?php require('models/order_details_modal.php'); ?>
<?php require('includes/footer.php'); ?>

<script src="ajax/sale/update_status.js"></script>
<script src="ajax/sale/manage_job.js"></script>
<script src="ajax/sale/delete_item_master.js"></script>

<script>


 $("#ActivityTable").DataTable({
        "responsive": false,
        "lengthChange": false,
        "autoWidth": false,
        "ordering": true,
        "order": [
            [0, "desc"]
        ],
        "pageLength": 100000000000, // Set default page length
        "buttons": [{
                extend: 'excelHtml5',
                text: 'Export to Excel',
                titleAttr: 'Export to Excel',
                footer: true,
                exportOptions: {
                    modifier: {
                        page: 'all'
                    },
                    format: {
                        footer: function(data, column, row) {
                            // Show total only in the first column, empty in others
                            if (column === 0) {
                                return "Total";
                            }
                            return column >= 8 && column <= 12 ? data : '';
                        }
                    }
                }
            },
            {
                extend: 'csvHtml5',
                text: 'Export to CSV',
                titleAttr: 'Export to CSV',
                footer: true,
                exportOptions: {
                    modifier: {
                        page: 'all'
                    },
                    format: {
                        footer: function(data, column, row) {
                            // Show total only in the first column, empty in others
                            if (column === 0) {
                                return "Total";
                            }
                            return column >= 8 && column <= 12 ? data : '';
                        }
                    }
                }
            },
            {
                extend: 'print',
                text: 'Print',
                title: 'Order Report',
                titleAttr: 'Print',
                footer: true,
                exportOptions: {
                    columns: ':visible',
                    modifier: {
                        page: 'all'
                    },
                    format: {
                        footer: function(data, column, row) {
                            return column === 0 ? "Total" : (column >= 8 && column <= 12 ? data : '');
                        }
                    }
                },
                customize: function(win) {
                    $(win.document.body)
                        .prepend('<h2>Master Report | Ankurropvatika</h2><p>From : ' + fromDate + ' - To : ' + toDate + '</p>');

                    // Adjusting colors for order statuses in the PDF
                    var statusColors = {
                        'New Order': '#007bff',
                        'Inprogress': '#ffc107',
                        'Dispatched': '#97E7E5',
                        'Delivered': '#009DD1',
                        'Completed': '#7ED348',
                        'Cancelled': '#dc3545',
                        'Order Closed': '#6c757d'
                    };
                    console.log('star', statusColors[status]);

                }
            }
        ],

        "footerCallback": function(row, data, start, end, display) {
            var api = this.api();

            // Helper function to calculate the sum of a column
            var intVal = function(i) {
                return typeof i === 'string' ? i.replace(/[\$,]/g, '') * 1 :
                    typeof i === 'number' ? i : 0;
            };

            

            var quantityTotal = api
                .column(0, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);

           
                
            // Update the footer with the calculated totals
            $(api.column(5).footer()).html(quantityTotal.toFixed(2));
        }
    }).buttons().container().appendTo('#ActivityTable_wrapper .col-md-6:eq(0)');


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

    $(document).ready(function() {

        $(document).on('click', '.order_details', function() {
            var order_id = $(this).data('orderid');
            // Set order_id attribute for Generate Invoice button
            $('.generate_invoice').attr('data-orderid', order_id);
            console.log('order_id', order_id);
            // Perform AJAX request to fetch order details
            $.ajax({
                type: "POST",
                url: "actions/sale/fetch_order_details.php",
                data: {
                    order_id: order_id
                },
                dataType: 'json',
                success: function(response) {
                    console.log('response', response);
                    // Update order details in the modal

                    // Define badge class based on order status
                    var badgeClass = '';
                    var badgeStyle = ''; // Variable to hold inline styles for custom colors
                    // if (response.order_status == 'Processing-S&G' || response.order_status == 'Processing-G&C') {
                    //     response.order_status = 'Inprogress';
                    // }
                    switch (response.order_status) {
                        case 'New Order':
                            badgeClass = 'badge-primary';
                            break;
                            // case 'Inprogress':
                            //     badgeClass = 'badge-warning';
                            //     break;
                        case 'Processing-G&C':
                            badgeStyle = 'background-color: #ffa213 !important; color: black !important;';
                            break;
                        case 'Processing-S&G':
                            badgeStyle = 'background-color: #f6de4b !important; color: black !important;';
                            break;
                        case 'Billed':
                            badgeClass = 'badge-info';
                            break;
                        case 'Dispatched':
                            badgeStyle = 'background-color: #97E7E5; color: black;'; // Inline style
                            break;
                        case 'Delivered':
                            badgeStyle = 'background-color: #009DD1; color: white;'; // Inline style
                            break;
                        case 'Completed':
                            // badgeClass = 'badge-completed'; // Custom class for light green color
                            badgeStyle = 'background-color: #7ED348 !important; color: white;'; // Inline style
                            break;
                        case 'Cancelled':
                            badgeClass = 'badge-danger';
                            break;
                        default:
                            badgeClass = 'badge-light';
                            break;
                    }


                    $('.order_id').text(response.order_id);
                    $('.order_date').text(response.order_date);
                    $('.customer_name').text(response.customer_name);
                    $('.customer_mobile').text(response.customer_mobile);
                    $('.order_status').html('<span class="badge ' + badgeClass + '" style="' + badgeStyle + '">' + response.order_status + '</span>');
                    $('.customer_address').text(response.customer_address);
                    $('.imName').text(response.category_name);
                    $('.category_name').text(response.item_name);
                    $('.qty').text(response.quantity);
                    $('.order_date').text(response.order_date);
                    $('.del_date').text(response.delivery_date);
                    $('.adv_amnt').text(response.advance_payment);
                    $('.price').text(response.price);
                    $('.total_amount').text(response.total_amount);
                    $('.balance').text(response.balance);
                    $('.delivery_mode').text(response.delivery_mode); // Add this line to display delivery_mode

                    // Show or hide Cancel Reason based on its presence in the response
                    if (response.cancel_reason) {
                        $('#reason').text(response.cancel_reason).show();
                        $('#cancelReasonLabel').show();
                    } else {
                        $('#reason').text('').hide();
                        $('#cancelReasonLabel').hide();
                    }

                    // Show or hide UTR No. field based on its presence in the response
                    if (response.payment_mode === 'UPI' && response.UTRNo) {
                        $('.view_utr-field').show();
                        $('.viewUtrNo').text(response.UTRNo);
                    } else if ((response.payment_mode === 'Cheque' || response.payment_mode === 'NetBanking') && response.cheque_no) {
                        $('.view_cheque-field').show();
                        $('.viewChequeNo').text(response.cheque_no);
                    } else {
                        $('.view_utr-field').hide();
                        $('.view_cheque-field').hide();
                    }

                },
                error: function(jqXHR, textStatus, errorThrown) {
                    // Handle error if needed
                    console.error("AJAX Error: " + textStatus, errorThrown);
                }
            });
        });

        // Generate Invoice button click event
        $('.generate_invoice').click(function(e) {
            e.preventDefault();
            var order_id = $(this).data('orderid');
            console.log('Generate Invoice for order_id:', order_id);
            // Redirect to invoice generation page with order_id
            if (order_id !== "") {
                window.location.href = 'generate-recipt.php?id=' + order_id;
            } else {
                console.error('Order ID is missing.');
            }
        });
    });

    function fetchItems(categoryId) {
        $.ajax({
            url: 'actions/sale/fetch_items.php', // Replace with the URL of your PHP script to fetch items
            type: 'POST',
            data: {
                category_id: categoryId
            },
            dataType: 'json',
            success: function(response) {
                $('#item_name').empty(); // Clear previous options
                if (response && response.length > 0) {
                    response.forEach(function(item) {
                        $('#item_name').append('<option value="' + item.item_id + '">' + item.item_name + '</option>');
                    });
                } else {
                    $('#item_name').append('<option value="" disabled>No Items Found</option>');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error fetching items:', error);
            }
        });
    }
</script>

<script>
    // Check if the session variable for status is set
    <?php
    if (isset($_SESSION['status'])) {
    ?>

        // Display the appropriate SweetAlert message based on the status
        <?php
        if ($_SESSION['status_code'] == 'success') {
        ?>
            swal.fire("Success", "<?php echo $_SESSION['status']; ?>", "success");
        <?php
        } else if ($_SESSION['status_code'] == 'error') {
        ?>
            swal.fire("Error", "Error: <?php echo $_SESSION['status']; ?>", "error");
        <?php
        }
        ?>

        // Unset the session variable after displaying the alert
        <?php
        unset($_SESSION['status']);
        unset($_SESSION['status_code']);
        ?>

    <?php
    }
    ?>
</script>
<script>
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });
</script>
<script>
    document.getElementById('clearButton').addEventListener('click', function() {
        // Reset the form
        document.getElementById('filterForm').reset();

        // Remove URL parameters
        window.location.href = window.location.pathname;
    });
</script>