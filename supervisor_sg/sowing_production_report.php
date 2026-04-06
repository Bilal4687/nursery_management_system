<?php
$current_page = "Sowing Production Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?>
<style>
    @media print {

        #filterForm,
        .action-column,
        .dataTables_filter,
        /* Hides the search box */
        .dataTables_length,
        /* Hides the page length dropdown */
        .dataTables_paginate,
        /* Hides the pagination controls */
        .dataTables_info {
            /* Hides the info text (e.g., "Showing 1 to 10 of 57 entries") */
            display: none;
        }
    }
</style>

<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-md-12">
                    <h1 class="m-0 text-center"><b>Sowing Production Report</b></h1>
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
                                        <label for="lot_status">Status</label>
                                        <select name="lot_status" id="lot_status" class="custom-select">
                                            <option selected disabled value="Select">Select</option>
                                            <option value="All" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All') ? 'selected' : '' ?>>All</option>
                                            <option value="Sowing" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sowing') ? 'selected' : '' ?>>Sowing Done</option>
                                            <option value="Germinated" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Germinated') ? 'selected' : '' ?>>Germinated</option>
                                            <!-- <option value="Growing_Done" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_Done') ? 'selected' : '' ?>>Ready To Sorting</option>
                                                <option value="Sorting_In_Progress" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sorting_In_Progress') ? 'selected' : '' ?>>Sorting Done</option> -->
                                            <!-- <option value="Ready_To_Dispatch" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Ready_To_Dispatch') ? 'selected' : '' ?>>Ready To Dispatch</option> -->
                                        </select>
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
                                                echo '<option value="">All</option>';
                                                while ($row_for_item_names = $result_for_item_names->fetch_assoc()) {
                                                    // Check if this item_id matches the selected variety_name from the URL
                                                    $selected = (isset($_GET['variety_name']) && $_GET['variety_name'] == $row_for_item_names['item_name']) ? 'selected' : '';
                                                    echo '<option value="' . $row_for_item_names['item_name'] . '" ' . $selected . '>' . $row_for_item_names['item_name'] . '</option>';
                                                }
                                            } else {
                                                echo '<option value="">No items available</option>';
                                            }
                                            ?>
                                        </select>
                                    </div>

                                    <div class="col-md-3" style="margin-top: 30px;">
                                        <div class="row">
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Apply Filter</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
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
                                                        <b>Sowing Production Report</b>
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
                            <!-- Common Section Ended  -->
                            <!-- ShiftedStatus Table  -->

                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Sowing Report Started -->
                                    <?php

                                    if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sowing') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                    ?>

                                        <div class="card mt-0">
                                            <div class="card-body">
                                                <h3 class="h5 text-center"><b>Sowing Summary</b></h3>
                                                <div class="table-responsive">
                                                    <table class="table table-sm nowrap" id="SowingSummaryTable" style="margin: 0 auto; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                                <th>Variety Name</th>
                                                                <th>Production Qty</th>
                                                                <th>Sowing Done Qty</th>
                                                                <th>Germinated Qty</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
    <?php
    // Check if any filter is set
    $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['variety_name']) && $_GET['variety_name'] != 'All');

    // Initialize where conditions array
    $where_conditions = ["(sg.lot_status = 'Sowing' OR sg.lot_status = 'Germinated')"];

    if ($filters_applied) {
        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
            $from_date = $_GET['from_date'] . ' 00:00:00';
            $where_conditions[] = "((sg.lot_status = 'Sowing' AND sg.sowing_date >= '$from_date') OR (sg.lot_status = 'Germinated' AND sg.updated_at >= '$from_date'))";
        }

        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
            $to_date = $_GET['to_date'] . ' 23:59:59';
            $where_conditions[] = "((sg.lot_status = 'Sowing' AND sg.sowing_date <= '$to_date') OR (sg.lot_status = 'Germinated' AND sg.updated_at <= '$to_date'))";
        }

        // Variety Name Filter
        if (isset($_GET['variety_name']) && !empty($_GET['variety_name']) && $_GET['variety_name'] != 'All') {
            $variety_name = $_GET['variety_name'];
            $where_conditions[] = "im.item_name = '$variety_name'";
        }
    }

    // Build the WHERE clause for the query
    $where_sql = count($where_conditions) > 0 ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

    // Modified SQL query to handle the 'Sowing Done Qty' and 'Germinated Qty' separately
      $sql = "SELECT 
                    im.item_name AS variety_name, 
                    SUM(CASE WHEN sg.lot_status = 'Sowing' THEN sg.tray_quantity_requested * iv.variation_value ELSE 0 END) AS sowing_done_qty,
                    SUM(CASE WHEN sg.lot_status = 'Germinated' THEN sg.tray_quantity_requested * iv.variation_value ELSE 0 END) AS germinated_qty,
                    SUM(sg.tray_quantity_requested * iv.variation_value) AS total_production_qty
                FROM 
                    lot_sg sg
                LEFT JOIN 
                    items_master im ON sg.item_id = im.item_id
                LEFT JOIN 
                    items_master im2 ON sg.tray_item_id = im2.item_id
                LEFT JOIN 
                    items_variations iv ON iv.variation_id = im2.variation_id
                $where_sql
                GROUP BY 
                    im.item_name";

    // Execute the query
    $result = $conn->query($sql);

    // Check if there are results
    if ($result->num_rows > 0) {
        // Loop through the results and display them
        while ($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?= $row['variety_name'] ?></td>
                <td><?= $row['total_production_qty'] ?></td>
                <td><?= $row['sowing_done_qty'] ?></td>
                <td><?= $row['germinated_qty'] ?></td>
            </tr>
            <?php
        }
    } else {
        echo "<tr><td colspan='4'>No data found</td></tr>";
    }
    ?>
</tbody>

                                                    </table>
                                                </div>
                                            </div>

                                        </div>


                                        <div class="card mt-0">
                                            <div class="card-body">

                                                <h3 class="h5 text-center"><b>Sowing List</b></h3>
                                                <div class="table-responsive">
                                                    <table class="table table-sm nowrap" id="SowingList" style="margin: 0 auto; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                                <th>sr no</th>
                                                                <th>Sowing Date</th>
                                                                <th>Variety Name</th>
                                                                <th>Lot No</th>
                                                                <!-- <th>Packet Size</th> -->
                                                                <th>Packet Qty</th>
                                                                <th>Tray Size</th>
                                                                <th>Production Qty</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $sv_sr_no = 1;
                                                            // Check if any filter is set
                                                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                            // Initialize where conditions array
                                                            // $or_conditions = [" (gcs.lot_status = 'Growing Done' OR gcs.lot_status = 'Growing In Progress' OR gcsw.phase = 'Growing & Caring') "];
                                                            // $where_conditions = ["(sg.lot_status = 'Sowing' OR sg.lot_status = 'Germinated')"];
                                                            $where_conditions = ["(sg.lot_status = 'Sowing')"];

                                                            if ($filters_applied) {
                                                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                    $where_conditions[] = "sg.sowing_date >= '$from_date'";
                                                                }

                                                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                    $where_conditions[] = "sg.sowing_date <= '$to_date'";
                                                                }

                                                                // Variety Name Filter
                                                                if (isset($_GET['variety_name']) && !empty($_GET['variety_name']) && $_GET['variety_name'] != 'All') {
                                                                    $variety_name = $_GET['variety_name'];
                                                                    $where_conditions[] = "sg.item_name = '$variety_name'";
                                                                }



                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    // $where_sql = 'WHERE ' . implode(' OR ', $where_conditions);
                                                                    $where_sql .= 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }

                                                                $sql = "SELECT sg.sowing_date, im.item_name, sg.packets_size, sg.packets_qty, sg.item_id, sg.tray_item_id, sg.tray_quantity_requested, sg.delivery_date, sg.lot_no, 
                                                                        im.item_id,  im.variation_id, im2.item_id, im2.variation_id AS tray_variation, iv.variation_value, iv.variation_type, sg.lot_status
                                                                        FROM lot_sg sg
                                                                        LEFT JOIN items_master im ON sg.item_id = im.item_id
                                                                        LEFT JOIN items_master im2 ON sg.tray_item_id = im2.item_id
                                                                        LEFT JOIN items_variations iv ON iv.variation_id = im2.variation_id
                                                                        $where_sql";

                                                                $result = $conn->query($sql);
                                                                $totalProductionCount = 0;



                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {

                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                                        $row['sowing_date'] = $formatted_order_date;
                                                                        $totalProductionCount += $row['tray_quantity_requested'] * $row['variation_value'];


                                                            ?>
                                                                        <tr>
                                                                            <td><?= $sv_sr_no++ ?></td>
                                                                            <td><?= $row['sowing_date'] ?></td>
                                                                            <td><?= $row['item_name'] ?></td>
                                                                            <td><?= $row['lot_no'] ?></td>
                                                                            <!-- <td><?= $row['packets_size'] ?></td> -->
                                                                            <td><?= $row['packets_qty'] ?></td>
                                                                            <td><?= $row['variation_value']  . ' ' . $row['variation_type'] ?></td>
                                                                            <!-- <td><?= $row['delivery_date'] ?></td> -->
                                                                            <td><?= $row['tray_quantity_requested'] * $row['variation_value'] ?></td>
                                                                            <td>
                                                                                <?php
                                                                                $status = $row['lot_status'];

                                                                                $badge_class = '';
                                                                                if ($status == 'Sowing') {
                                                                                    $badge_class = 'badge-success';
                                                                                } else {
                                                                                    $badge_class = 'badge-success';
                                                                                }
                                                                                ?>
                                                                                <span class="badge <?= $badge_class ?>">Sowing Done</span>

                                                                            </td>
                                                                        </tr>

                                                            <?php

                                                                    }
                                                                    echo "<tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td><b>Total</b></td>
                                                                        <td><b>$totalProductionCount<b></td>
                                                                        <td></td>
                                                                
                                                                        
                                                                    </tr>";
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

                                        <!-- <div class="card mb-3">
                                            <div class="card-body">
                                                <h3 style="margin-top: 10px;" class="h5 text-center"><b>Sowing Activity Workers</b></h3>
                                                <div class="table-responsive">
                                                    <table class="table table-sm nowrap" id="SowingActivityWorkers" style="margin: 0 auto; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                                <th>sr no</th>
                                                                <th>Worker Name</th>
                                                                <th>Hours</th>
                                                                <th>Lot No</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $SW_sr_no = 1;
                                                            // Check if any filter is set
                                                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                            // Initialize where conditions array
                                                            $where_conditions = ["(sg.lot_status = 'Sowing' OR sg.lot_status = 'Germinated')"];

                                                            if ($filters_applied) {
                                                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                    $where_conditions[] = "sg.sowing_date >= '$from_date'";
                                                                }

                                                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                    $where_conditions[] = "sg.sowing_date <= '$to_date'";
                                                                }

                                                                // Variety Name Filter
                                                                if (isset($_GET['variety_name']) && !empty($_GET['variety_name']) && $_GET['variety_name'] != 'All') {
                                                                    $variety_name = $_GET['variety_name'];
                                                                    $where_conditions[] = "sg.item_name = '$variety_name'";
                                                                }



                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }

                                                                // Updated SQL Query for aggregation
                                                                $sql = "SELECT 
                                                            sgw.worker_id, 
                                                            sgw.lot_sg_id, 
                                                            sgw.worker_name, 
                                                            GROUP_CONCAT(DISTINCT sgw.working_hr ORDER BY FIELD(sgw.working_hr, 'Full Day', 'Half Day') SEPARATOR ', ') AS working_hours, 
                                                            GROUP_CONCAT(DISTINCT sgw.lot_no SEPARATOR ', ') AS lot_numbers 
                                                        FROM 
                                                            lot_sg__worker sgw 
                                                        LEFT JOIN 
                                                            lot_sg sg ON sg.lot_sg_id = sgw.lot_sg_id 
                                                        $where_sql 
                                                        GROUP BY 
                                                            sgw.worker_name";

                                                                $result = $conn->query($sql);

                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                            ?>
                                                                        <tr>
                                                                            <td style="padding: 0; margin: 0;"><?= $SW_sr_no++ ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= htmlspecialchars($row['worker_name']) ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= htmlspecialchars($row['working_hours']) ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= htmlspecialchars($row['lot_numbers']) ?></td>
                                                                        </tr>
                                                            <?php
                                                                    }
                                                                } else {
                                                                    echo "<tr><td colspan='4'>No Worker Found</td></tr>";
                                                                }
                                                            } else {
                                                                echo "<tr><td colspan='4'>Please apply filters to see the Lots list.</td></tr>";
                                                            }
                                                            ?>
                                                        </tbody>

                                                    </table>
                                                </div>
                                            </div>
                                        </div> -->

                                    <?php

                                    }

                                    ?>
                                    <!-- Sowing Report Ended  -->

                                    <?php

                                    if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Germinated') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                    ?>
                                        <div class="card mt-0">
                                            <div class="card-body">

                                                <h3 class="h5 text-center"><b>Germinated List</b></h3>
                                                <div class="table-responsive">
                                                    <table class="table table-sm nowrap" id="GerminatedList" style="margin: 0 auto; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                                <th>sr no</th>
                                                                <th>Sowing Date</th>
                                                                <th>Variety Name</th>
                                                                <th>Lot No</th>
                                                                <!--<th>Packet Size</th>-->
                                                                <!--<th>Packet Qty</th>-->
                                                                <th>Tray Size</th>
                                                                <!-- <th>Delivery Date</th> -->
                                                                <th>Production Qty</th>
                                                                <th>Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $sv_sr_no = 1;
                                                            // Check if any filter is set
                                                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                            // Initialize where conditions array
                                                            // $or_conditions = [" (gcs.lot_status = 'Growing Done' OR gcs.lot_status = 'Growing In Progress' OR gcsw.phase = 'Growing & Caring') "];
                                                            $where_conditions = ["sg.lot_status = 'Germinated'"];

                                                            if ($filters_applied) {
                                                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                    $where_conditions[] = "sg.updated_at >= '$from_date'";
                                                                }

                                                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                    $where_conditions[] = "sg.updated_at <= '$to_date'";
                                                                }

                                                                // Variety Name Filter
                                                                if (isset($_GET['variety_name']) && !empty($_GET['variety_name']) && $_GET['variety_name'] != 'All') {
                                                                    $variety_name = $_GET['variety_name'];
                                                                    $where_conditions[] = "sg.item_name = '$variety_name'";
                                                                }


                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    // $where_sql = 'WHERE ' . implode(' OR ', $where_conditions);
                                                                    $where_sql .= 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }

                                                                 $sql = "SELECT sg.updated_at, sg.sowing_date, im.item_name, sg.packets_size, sg.packets_qty, sg.item_id, sg.tray_item_id, sg.tray_quantity_requested, sg.delivery_date, sg.lot_no, 
                                                                    im.item_id,  im.variation_id, im2.item_id, im2.variation_id AS tray_variation, iv.variation_value, iv.variation_type, sg.lot_status
                                                                    FROM lot_sg sg
                                                                    LEFT JOIN items_master im ON sg.item_id = im.item_id
                                                                    LEFT JOIN items_master im2 ON sg.tray_item_id = im2.item_id
                                                                    LEFT JOIN items_variations iv ON iv.variation_id = im2.variation_id
                                                                    $where_sql";

                                                                $result = $conn->query($sql);
                                                                $totalProductionCount = 0;



                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {

                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                                        $row['sowing_date'] = $formatted_order_date;
                                                                        $totalProductionCount += $row['tray_quantity_requested'] * $row['variation_value'];


                                                            ?>
                                                                        <tr>
                                                                            <td><?= $sv_sr_no++ ?></td>
                                                                            <td><?= $row['sowing_date'] ?></td>
                                                                            <td><?= $row['item_name'] ?></td>
                                                                            <td><?= $row['lot_no'] ?></td>
                                                                            <!--<td><?= $row['packets_size'] ?></td>-->
                                                                            <!--<td><?= $row['packets_qty'] ?></td>-->
                                                                            <td><?= $row['variation_value']  . ' ' . $row['variation_type'] ?></td>
                                                                            <!-- <td><?= $row['delivery_date'] ?></td> -->
                                                                            <td><?= $row['tray_quantity_requested'] * $row['variation_value'] ?></td>
                                                                            <td>
                                                                                <?php
                                                                                $status = $row['lot_status'];

                                                                                $badge_class = '';
                                                                                if ($status == 'Sowing') {
                                                                                    $badge_class = 'badge-success';
                                                                                } else {
                                                                                    $badge_class = 'badge-success';
                                                                                }
                                                                                ?>
                                                                                <span class="badge <?= $badge_class ?>"><?= $status ?></span>

                                                                            </td>
                                                                        </tr>

                                                            <?php

                                                                    }
                                                                    echo "<tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td><b>Total</b></td>
                                                                        <td><b>$totalProductionCount<b></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                
                                                                        
                                                                    </tr>";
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
    document.getElementById('clearButton').addEventListener('click', function() {
        // Reset the form
        document.getElementById('filterForm').reset();

        // Remove URL parameters
        window.location.href = window.location.pathname;
    });
</script>

<script>
    $("#SowingSummaryTable").DataTable({
        "responsive": false,
        "lengthChange": false,
        "autoWidth": false,
        "ordering": true,
        "order": [
            [0, "desc"]
        ],
        "pageLength": 10000000, // Set default page length to 100
    }).buttons().container().appendTo('#SowingSummaryTable_wrapper .col-md-6:eq(0)');

    $("#SowingList").DataTable({
        "responsive": false,
        "lengthChange": false,
        "autoWidth": false,
        "ordering": true,
        "order": [
            [0, "desc"]
        ],
        "pageLength": 10000000, // Set default page length to 100
    }).buttons().container().appendTo('#SowingList_wrapper .col-md-6:eq(0)');


    $("#GerminatedList").DataTable({
        "responsive": false,
        "lengthChange": false,
        "autoWidth": false,
        "ordering": true,
        "order": [
            [0, "desc"]
        ],
        "pageLength": 10000000, // Set default page length to 100
    }).buttons().container().appendTo('#GerminatedList_wrapper .col-md-6:eq(0)');
</script>