<?php
$current_page = "Orders Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?>
<style>
    @media print {

        #filterForm,
        .action-column {
            display: none;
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
                                    <div class="col-md-3">
                                        <label for="from_date">From Date</label>
                                        <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="to_date">To Date</label>
                                        <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="lot_status">Status</label>
                                        <select name="lot_status" id="lot_status" class="custom-select">
                                            <option selected disabled value="Select">Select</option>
                                            <option value="All" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All') ? 'selected' : '' ?>>All</option>
                                            <option value="Growing_In_Progress" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_In_Progress') ? 'selected' : '' ?>>Growing In Progress</option>
                                            <option value="Growing_Done" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_Done') ? 'selected' : '' ?>>Growing Done</option>
                                            <option value="Sorting_In_Progress" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sorting_In_Progress') ? 'selected' : '' ?>>Sorting In Progress</option>
                                            <option value="Ready_To_Dispatch" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Ready_To_Dispatch') ? 'selected' : '' ?>>Ready To Dispatch</option>
                                        </select>
                                    </div>

                                    <div class="col-m3 mt-4">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Filter</button>
                                            </div>
                                            <div class="col-md-6">
                                                <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12 mt-3">
                                        <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                    </div>
                                </div>
                            </form>

                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Filtered Orders Card for lot_gcs -->

                                    <?php

                                    if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_In_Progress') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_Done') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                    ?>
                                        <div class="card mb-3">
                                            <h3 style="text-align: center;"><b>Growing Summary</b> <b><?php if (isset($_GET['from_date']) && isset($_GET['to_date'])) echo '(from ' . $_GET['from_date'] . ' to ' . $_GET['to_date'] . ')'; ?></b></h3>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered" style="margin: 0 auto; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                                <th>Growing Status</th>
                                                                <th>Number of Lots</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            // Check if any filter is set
                                                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                            if ($filters_applied) {
                                                                // Define all possible Growing statuses
                                                                $all_statuses = [
                                                                    'Growing_In_Progress' => 'Growing In Progress',
                                                                    'Growing_Done' => 'Growing Done',
                                                                ];

                                                                // Initialize where conditions array
                                                                $where_conditions_count = [];
                                                                $params = [];

                                                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                    $where_conditions_count[] = "date_of_movement_crop >= ?";
                                                                    $params[] = $from_date;
                                                                }

                                                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                    $where_conditions_count[] = "date_of_movement_crop <= ?";
                                                                    $params[] = $to_date;
                                                                }

                                                                $show_all_statuses = true;  // By default, show all statuses

                                                                if (isset($_GET['lot_status']) && !empty($_GET['lot_status']) && $_GET['lot_status'] != 'All') {
                                                                    $order_status = str_replace('_', ' ', $_GET['lot_status']);
                                                                    $where_conditions_count[] = "lot_status = ?";
                                                                    $params[] = $order_status;
                                                                    $show_all_statuses = false;  // Show only the selected status
                                                                }

                                                                $where_sql_count = '';
                                                                if (count($where_conditions_count) > 0) {
                                                                    $where_sql_count = 'WHERE ' . implode(' AND ', $where_conditions_count);
                                                                }

                                                                // Prepare and execute order counts query
                                                                $lot_status_sql = "SELECT lot_status, COUNT(*) AS lot_status_count FROM lot_gcs $where_sql_count GROUP BY lot_status";
                                                                $stmt = $conn->prepare($lot_status_sql);

                                                                if ($stmt === false) {
                                                                    die('Prepare failed: ' . htmlspecialchars($conn->error));
                                                                }

                                                                if (!empty($params)) {
                                                                    $types = str_repeat('s', count($params));
                                                                    $stmt->bind_param($types, ...$params);
                                                                }

                                                                $stmt->execute();
                                                                $result = $stmt->get_result();
                                                                $lot_status_counts = [];
                                                                while ($row = $result->fetch_assoc()) {
                                                                    $lot_status_counts[$row['lot_status']] = $row['lot_status_count'];
                                                                }
                                                                $stmt->close();

                                                                if ($show_all_statuses) {
                                                                    // Display all statuses with their counts
                                                                    foreach ($all_statuses as $key => $status) {
                                                                        $count = isset($lot_status_counts[$status]) ? $lot_status_counts[$status] : 0;
                                                                        echo "<tr><td>" . htmlspecialchars($status) . "</td><td>" . htmlspecialchars($count) . "</td></tr>";
                                                                    }

                                                                    // Total count query
                                                                    $total_lot_sql = "SELECT COUNT(*) AS total_lot FROM lot_gcs $where_sql_count";
                                                                    $stmt = $conn->prepare($total_lot_sql);

                                                                    if ($stmt === false) {
                                                                        die('Prepare failed: ' . htmlspecialchars($conn->error));
                                                                    }

                                                                    if (!empty($params)) {
                                                                        $stmt->bind_param($types, ...$params);
                                                                    }

                                                                    $stmt->execute();
                                                                    $result = $stmt->get_result();
                                                                    $total_lot = $result->fetch_assoc()['total_lot'];
                                                                    $stmt->close();

                                                                    echo "<tr><td><b>Total</b></td><td><b>" . htmlspecialchars($total_lot) . "</b></td></tr>";
                                                                } else {
                                                                    // Display only the selected status
                                                                    $count = isset($lot_status_counts[$order_status]) ? $lot_status_counts[$order_status] : 0;
                                                                    echo "<tr><td>" . htmlspecialchars($order_status) . "</td><td>" . htmlspecialchars($count) . "</td></tr>";
                                                                }
                                                            } else {
                                                                echo "<tr><td colspan='2'>Please apply filters to see the data.</td></tr>";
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



                                    <!-- Filtered Orders Card for lot_sorting -->
                                    <?php if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sorting_In_Progress' || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Ready_To_Dispatch')) || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                    ?>

                                        <div class="card mb-3">
                                            <h3 style="text-align: center;"><b>Sorting Summary</b> <b><?php if (isset($_GET['from_date']) && isset($_GET['to_date'])) echo '(from ' . $_GET['from_date'] . ' to ' . $_GET['to_date'] . ')'; ?></b></h3>
                                            <div class="card-body">
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered" style="margin: 0 auto; text-align: center;">
                                                        <thead>
                                                            <tr>
                                                                <th>Sorting Status</th>
                                                                <th>Number of Lots</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');
                                                            if ($filters_applied) {
                                                                // Define all possible Sorting statuses
                                                                $all_sorting_statuses = [
                                                                    'Sorting_In_Progress' => 'Sorting In Progress',
                                                                    'Ready_To_Dispatch' => 'Ready To Dispatch',
                                                                ];

                                                                $where_conditions_count = [];
                                                                $params = [];

                                                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                    $where_conditions_count[] = "created_at >= ?";
                                                                    $params[] = $from_date;
                                                                }

                                                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                    $where_conditions_count[] = "created_at <= ?";
                                                                    $params[] = $to_date;
                                                                }

                                                                $show_all_statuses = true;

                                                                if (isset($_GET['lot_status']) && !empty($_GET['lot_status']) && $_GET['lot_status'] != 'All') {
                                                                    $order_status = str_replace('_', ' ', $_GET['lot_status']);
                                                                    $where_conditions_count[] = "lot_status = ?";
                                                                    $params[] = $order_status;
                                                                    $show_all_statuses = false;
                                                                }

                                                                $where_sql_count = '';
                                                                if (count($where_conditions_count) > 0) {
                                                                    $where_sql_count = 'WHERE ' . implode(' AND ', $where_conditions_count);
                                                                }

                                                                $lot_status_sql = "SELECT lot_status, COUNT(*) AS lot_status_count FROM lot_sorting $where_sql_count GROUP BY lot_status";
                                                                $stmt = $conn->prepare($lot_status_sql);

                                                                if ($stmt === false) {
                                                                    die('Prepare failed: ' . htmlspecialchars($conn->error));
                                                                }

                                                                if (!empty($params)) {
                                                                    $types = str_repeat('s', count($params));
                                                                    $stmt->bind_param($types, ...$params);
                                                                }

                                                                $stmt->execute();
                                                                $result = $stmt->get_result();
                                                                $lot_status_counts = [];
                                                                while ($row = $result->fetch_assoc()) {
                                                                    $lot_status_counts[$row['lot_status']] = $row['lot_status_count'];
                                                                }
                                                                $stmt->close();

                                                                if ($show_all_statuses) {
                                                                    foreach ($all_sorting_statuses as $key => $status) {
                                                                        $count = isset($lot_status_counts[$status]) ? $lot_status_counts[$status] : 0;
                                                                        echo "<tr><td>" . htmlspecialchars($status) . "</td><td>" . htmlspecialchars($count) . "</td></tr>";
                                                                    }

                                                                    $total_lot_sql = "SELECT COUNT(*) AS total_lot FROM lot_sorting $where_sql_count";
                                                                    $stmt = $conn->prepare($total_lot_sql);

                                                                    if ($stmt === false) {
                                                                        die('Prepare failed: ' . htmlspecialchars($conn->error));
                                                                    }

                                                                    if (!empty($params)) {
                                                                        $stmt->bind_param($types, ...$params);
                                                                    }

                                                                    $stmt->execute();
                                                                    $result = $stmt->get_result();
                                                                    $total_lot = $result->fetch_assoc()['total_lot'];
                                                                    $stmt->close();

                                                                    echo "<tr><td><b>Total</b></td><td><b>" . htmlspecialchars($total_lot) . "</b></td></tr>";
                                                                } else {
                                                                    $count = isset($lot_status_counts[$order_status]) ? $lot_status_counts[$order_status] : 0;
                                                                    echo "<tr><td>" . htmlspecialchars($order_status) . "</td><td>" . htmlspecialchars($count) . "</td></tr>";
                                                                }
                                                            } else {
                                                                echo "<tr><td colspan='2'>Please apply filters to see the data.</td></tr>";
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    <?php
                                    } ?>


                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Lots List Card for lot_gcs -->
                                    <?php

                                    if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_In_Progress') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_Done') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                    ?>
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <h3 style="text-align: center;"><b>Growing List</b></h3>
                                                <div class="table-responsive">
                                                    <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example1">
                                                        <thead>
                                                            <tr>
                                                                <th>Lot ID</th>
                                                                <th>Date</th>
                                                                <th>Lot Number</th>
                                                                <th>Name</th>
                                                                <th>Tray Quantity</th>
                                                                <th>Location</th>
                                                                <th>Growing Status</th>
                                                                <!-- <th class="action-column">Action</th> -->
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');
                                                            if ($filters_applied) {
                                                                $where_conditions = [];

                                                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                    $where_conditions[] = "gcs.created_at >= '$from_date'";
                                                                }

                                                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                    $where_conditions[] = "gcs.created_at <= '$to_date'";
                                                                }

                                                                if (isset($_GET['lot_status']) && $_GET['lot_status'] != 'All') {
                                                                    $order_status = str_replace('_', ' ', $_GET['lot_status']);
                                                                    $where_conditions[] = "gcs.lot_status = '$order_status'";
                                                                }

                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }




                                                                $sql = "SELECT gcs.lot_gcs_id, gcs.tray_qty, gcs.created_at, gcs.transfered_to_shed, gcs.lot_status,gcs.lot_no,
                                                                         im.item_name
                                                                        FROM lot_gcs gcs
                                                                        LEFT JOIN items_master im ON gcs.item_id = im.item_id

                                                        $where_sql";
                                                                $result = $conn->query($sql);

                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['created_at']));
                                                                        $row['created_at'] = $formatted_order_date;


                                                            ?>
                                                                        <tr>
                                                                            <td><?= $row['lot_gcs_id'] ?></td>
                                                                            <td><?= $row['created_at'] ?></td>
                                                                            <td><span class="badge badge-secondary"><?= $row['lot_no'] ?></span></td>
                                                                            <td><?= $row['item_name'] ?></td>
                                                                            <td><?= $row['tray_qty'] ?></td>
                                                                            <td><?= $row['transfered_to_shed'] ?></td>
                                                                            <td>
                                                                                <?php
                                                                                $status = $row['lot_status'];
                                                                                $badge_class = '';
                                                                                switch ($status) {
                                                                                    case 'Growing In Progress':
                                                                                        $badge_class = 'badge-primary';
                                                                                        break;

                                                                                    case 'Growing Done':
                                                                                        $badge_class = 'badge-success';
                                                                                        break;

                                                                                    default:
                                                                                        $badge_class = 'badge-light';
                                                                                        break;
                                                                                }
                                                                                ?>
                                                                                <span class="badge <?= $badge_class ?>"><?= $status ?></span>
                                                                            </td>


                                                                            <!-- <td class="action-column">
                                                                        <a class="btn btn-primary btn-sm rounded-pill order_details" data-toggle="modal" data-target="#order_details_modal" data-orderid="<?= $row['lot_gcs_id'] ?>">
                                                                            <i class="fa fa-eye fs-18"></i>
                                                                        </a>
                                                                        <a class="btn btn-info btn-sm rounded-pill" href="edit_order.php?id=<?= $row['lot_gcs_id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit">
                                                                            <i class="fa fa-pencil fs-18"></i>
                                                                        </a>
                                                                    </td> -->
                                                                        </tr>
                                                            <?php
                                                                    }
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

                                    <!-- Filtered Orders Card for lot_sorting -->
                                    <?php if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sorting_In_Progress' || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Ready_To_Dispatch')) || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                    ?>

                                        <!-- Lots List Card for lot_sorting -->
                                        <div class="card mb-3">
                                            <div class="card-body">
                                                <h3 style="text-align: center;"><b>Sorting List</b></h3>
                                                <div class="table-responsive">
                                                    <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example2">
                                                        <thead>
                                                            <tr>
                                                                <th>Id</th>
                                                                <th>Date</th>
                                                                <th>Lot Number</th>
                                                                <th>Name</th>
                                                                <th>Tray Size</th>
                                                                <th>Tray Quantity</th>
                                                                <th>Quality A</th>
                                                                <th>Quality B</th>
                                                                <th>Wastage</th>
                                                                <th>Sorting Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                               $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');
                                                        
                                                            if ($filters_applied) {

                                                                $where_conditions = [];

                                                                if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                    $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                    $where_conditions[] = "sorting.created_at >= '$from_date'";
                                                                }

                                                                if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                    $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                    $where_conditions[] = "sorting.created_at <= '$to_date'";
                                                                }

                                                                if (isset($_GET['lot_status']) && $_GET['lot_status'] != 'All') {
                                                                    $order_status = str_replace('_', ' ', $_GET['lot_status']);
                                                                    $where_conditions[] = "sorting.lot_status = '$order_status'";
                                                                }

                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }

                                                                 $sql = "SELECT sorting.sorting_id, sorting.tray_taken, sorting.tray_size, sorting.date_sorted, sorting.quality_a, sorting.quality_b, sorting.wastage, sorting.lot_status, 
                                                                im.item_name, gcs.item_id, gcs.lot_no
                                                                FROM lot_sorting sorting 
                                                                LEFT JOIN lot_gcs gcs ON sorting.lot_gcs_id = gcs.lot_gcs_id
                                                                LEFT JOIN items_master im ON gcs.item_id = im.item_id $where_sql";
                                                                //To be continued

                                                                $result = $conn->query($sql);

                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['tray_size']));
                                                                        $row['tray_size'] = $formatted_order_date;

                                                                        $formatted_date_sorted = date('d-M-Y', strtotime($row['date_sorted']));
                                                                        $row['date_sorted'] = $formatted_date_sorted;
                                                            ?>
                                                                        <tr>
                                                                            <td><?= $row['sorting_id'] ?></td>
                                                                            <td><?= $row['date_sorted'] ?></td>
                                                                            <td><span class="badge badge-secondary"><?= $row['lot_no'] ?></span></td>
                                                                            <td><?= $row['item_name'] ?></td>
                                                                            <td><?= $row['tray_size'] ?></td>
                                                                            <td><?= $row['tray_taken'] ?></td>
                                                                            <td><?= $row['quality_a'] ?></td>
                                                                            <td><?= $row['quality_b'] ?></td>
                                                                            <td><?= $row['wastage'] ?></td>
                                                                            <td>
                                                                                <?php
                                                                                $status = $row['lot_status'];
                                                                                $badge_class = '';
                                                                                switch ($status) {
                                                                                    case 'Sorting In Progress':
                                                                                        $badge_class = 'badge-primary';
                                                                                        break;

                                                                                    case 'Ready To Dispatch':
                                                                                        $badge_class = 'badge-success';
                                                                                        break;

                                                                                    default:
                                                                                        $badge_class = 'badge-light';
                                                                                        break;
                                                                                }
                                                                                ?>
                                                                                <span class="badge <?= $badge_class ?>"><?= $status ?></span>
                                                                            </td>
                                                                            
                                                                            <!-- <td class="action-column">
                                                                                <a class="btn btn-primary btn-sm rounded-pill order_details" data-toggle="modal" data-target="#order_details_modal" data-orderid="<?= $row['sorting_id'] ?>">
                                                                                    <i class="fa fa-eye fs-18"></i>
                                                                                </a>
                                                                                <a class="btn btn-info btn-sm rounded-pill" href="edit_order.php?id=<?= $row['sorting_id'] ?>" data-toggle="tooltip" data-placement="top" title="Edit">
                                                                                    <i class="fa fa-pencil fs-18"></i>
                                                                                </a>
                                                                            </td> -->
                                                                        </tr>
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
                                    } ?>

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

<script src="ajax/update_status.js"></script>
<script src="ajax/manage_job.js"></script>
<script src="ajax/delete_item_master.js"></script>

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