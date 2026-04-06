<?php
$current_page = "Workers Report";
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
        background-color: #17a2b8 !important;
        color: white !important;
    }

    .summary .powderblue {
        background-color: powderblue !important;
        color: black !important;
    }

    .summary .success {
        background-color: #28a745 !important;
        color: white !important;
    }

    .summary .completed {
        background-color: #a8cf45 !important;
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
            font-size: 15px !important;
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
                    <h1 class="m-0">Return Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Return Report</li>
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
                                    <!-- Worker Name Dropdown (select2) -->
                                    <div class="col-md-3">
                                        <label for="worker_name">Worker Name</label>
                                        <select id="worker_name" name="worker_name" class="form-control select2">
                                            <option value="">Select Worker</option>
                                            <?php
                                            // Fetch worker names from the workers table
                                            $worker_sql = "SELECT * FROM workers"; // Adjust table and columns based on your DB schema
                                            $worker_result = $conn->query($worker_sql);

                                            if ($worker_result->num_rows > 0) {
                                                while ($worker_row = $worker_result->fetch_assoc()) {
                                                    $selected = (isset($_GET['worker_name']) && $_GET['worker_name'] == $worker_row['name']) ? 'selected' : '';
                                                    echo "<option value='{$worker_row['name']}' $selected>{$worker_row['name']}</option>";
                                                }
                                            } else {
                                                echo "<option value='' disabled>No workers found</option>";
                                            }
                                            ?>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label for="working_type">Working Type</label>
                                        <select id="working_type" name="working_type" class="form-control select2">
                                            <option value="">All</option>
                                            <option value="Sowing" <?= isset($_GET['working_type']) && $_GET['working_type'] == 'Sowing' ? 'selected' : '' ?>>Sowing</option>
                                            <option value="Growing_Caring" <?= isset($_GET['working_type']) && $_GET['working_type'] == 'Growing_Caring' ? 'selected' : '' ?>>Growing & Caring</option>
                                            <option value="Sorting" <?= isset($_GET['working_type']) && $_GET['working_type'] == 'Sorting' ? 'selected' : '' ?>>Sorting</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3 d-flex align-items-end">
                                        <div class="row w-100">
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%;">Apply Filter</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button" id="clearButton" class="btn btn-danger btn-sm" style="width: 100%;">Clear</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button id="printButton" class="btn btn-primary btn-sm" style="width: 100%; background-color: #17a2b8 !important;">Print Report</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                    <?php
                    $ForGrowingCaringandSorting = isset($_GET['working_type']) ? $_GET['working_type'] == 'Growing_Caring' || $_GET['working_type'] == 'Sorting' || $_GET['working_type'] == '' : '';

                    if ($ForGrowingCaringandSorting) {
                    ?>
                        <div class="row">
                            <div class="col-md-12">

                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 style="text-align: center;"><b>Worker Summary List</b></h3>
                                        <h5 style="text-align: center;">(Growing Caring & Sorting)</h5>
                                        <h6 style="text-align: center;">
                                            <?php
                                            if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
                                                echo 'from ' . date('d-M-Y', strtotime($_GET['from_date'])) . ' to ' . date('d-M-Y', strtotime($_GET['to_date']));
                                            } else if (isset($_GET['order_status']) && !empty($_GET['order_status']) && $_GET['order_status'] != 'All') {
                                                echo '(' . htmlspecialchars($_GET['order_status']) . ')';
                                            }
                                            ?>
                                        </h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example2">
                                                <thead>
                                                    <tr>
                                                        <th>Sr no</th>
                                                        <th>Date</th>
                                                        <th>Worker Name</th>
                                                        <th>Lot Numbers</th>
                                                        <th>Working Hours</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Check if any filter is set
                                                    $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']);

                                                    if ($filters_applied) {
                                                        $where_conditions = [];

                                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                            $from_date = $_GET['from_date'];
                                                            $where_conditions[] = "lw.working_date >= '$from_date'";
                                                        }

                                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                            $to_date = $_GET['to_date'];
                                                            $where_conditions[] = "lw.working_date <= '$to_date'";
                                                        }
                                                        if (isset($_GET['worker_name']) && !empty($_GET['worker_name'])) {
                                                            $worker_name = $_GET['worker_name'];
                                                            $where_conditions[] = "lw.worker_name = '$worker_name'";
                                                        }
                                                        if (isset($_GET['working_type']) && !empty($_GET['working_type'])) {
                                                            $working_type = isset($_GET['working_type']) && $_GET['working_type'] == 'Growing_Caring' ? 'Growing & Caring' : $_GET['working_type'];
                                                            $where_conditions[] = "lw.phase = '$working_type'";
                                                        }

                                                        // Construct WHERE SQL statement
                                                        $where_sql = '';
                                                        if (count($where_conditions) > 0) {
                                                            $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                        }

                                                        // SQL query to fetch data from the lot_gcs_workers table
                                                        $sql = "SELECT 
                                                        lw.worker_id,
                                                        lw.lot_no,
                                                        lw.worker_name,
                                                        lw.working_hours,
                                                        lw.working_date
                                                    FROM 
                                                        lot_gcs__worker lw
                                                    $where_sql
                                                    ORDER BY lw.worker_name, lw.working_date";

                                                        $result = $conn->query($sql);

                                                        // Check if there are any rows returned
                                                        if ($result->num_rows > 0) {
                                                            $workers_data = [];

                                                            while ($row = $result->fetch_assoc()) {
                                                                $worker_name = $row['worker_name'];
                                                                // Format the working date
                                                                $formatted_working_date = date('d-M-Y', strtotime($row['working_date']));
                                                                $working_date  = $formatted_working_date;

                                                                $lot_no = $row['lot_no'];
                                                                $working_hours = $row['working_hours'];


                                                                // Group by worker and working date
                                                                if (!isset($workers_data[$worker_name][$working_date])) {
                                                                    $workers_data[$worker_name][$working_date] = [
                                                                        'lot_nos' => [],
                                                                        'half_days' => 0, // Counter for Half Day records
                                                                        'full_day_flag' => false
                                                                    ];
                                                                }
                                                                // Append the lot number to the lot_nos array
                                                                $workers_data[$worker_name][$working_date]['lot_nos'][] = $lot_no;

                                                                // Check if the worker has worked a Full Day or Half Day
                                                                if (strtolower($working_hours) == 'full day') {
                                                                    $workers_data[$worker_name][$working_date]['full_day_flag'] = true;
                                                                } else {
                                                                    // Increment half day count
                                                                    $workers_data[$worker_name][$working_date]['half_days']++;
                                                                }
                                                            }

                                                            // Now display the summary table
                                                            $sr_no = 1;
                                                            foreach ($workers_data as $worker_name => $dates) {
                                                                foreach ($dates as $working_date => $data) {
                                                                    // Determine the working hours
                                                                    // Determine the working hours
                                                                    if ($data['full_day_flag'] || $data['half_days'] >= 2) {
                                                                        // Full Day if there is a Full Day or if there are 2 or more Half Days
                                                                        $working_hours = 'Full Day';
                                                                    } else {
                                                                        // Otherwise, if there is only 1 Half Day
                                                                        $working_hours = 'Half Day';
                                                                    }
                                                                    // Join lot numbers by commas
                                                                    $lot_nos = implode(', ', $data['lot_nos']);

                                                                    // Display each worker's summary
                                                                    echo "<tr>
                                                                        <td>{$sr_no}</td>
                                                                        <td>{$working_date}</td>
                                                                        <td>{$worker_name}</td>
                                                                        <td>{$lot_nos}</td>
                                                                        <td>{$working_hours}</td>
                                                                    </tr>";
                                                                    $sr_no++;
                                                                }
                                                            }
                                                        } else {
                                                            // No data found message
                                                            echo "<tr><td colspan='5'>No data found</td></tr>";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='5'>Please apply filters to see the worker report.</td></tr>";
                                                    }
                                                    ?>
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
                                        <h3 style="text-align: center;"><b>Worker List</b></h3>
                                        <h5 style="text-align: center;">(Growing Caring & Sorting)</h5>

                                        <div class="table-responsive">
                                            <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example1">
                                                <thead>
                                                    <tr>
                                                        <th>Sr no</th>
                                                        <th>Working Date</th>
                                                        <th>Worker Name</th>
                                                        <th>Lot No</th>
                                                        <th>Working Hours</th>
                                                        <th>Working Type</th>
                                                        <th>Unit</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Check if any filter is set
                                                    $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || isset($_GET['lot_no']);

                                                    if ($filters_applied) {
                                                        $where_conditions = [];

                                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                            $from_date = $_GET['from_date'];
                                                            $where_conditions[] = "lw.working_date >= '$from_date'";
                                                        }

                                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                            $to_date = $_GET['to_date'];
                                                            $where_conditions[] = "lw.working_date <= '$to_date'";
                                                        }

                                                        if (isset($_GET['lot_no']) && !empty($_GET['lot_no'])) {
                                                            $lot_no = $_GET['lot_no'];
                                                            $where_conditions[] = "lw.lot_no = '$lot_no'";
                                                        }

                                                        if (isset($_GET['worker_name']) && !empty($_GET['worker_name'])) {
                                                            $worker_name = $_GET['worker_name'];
                                                            $where_conditions[] = "lw.worker_name = '$worker_name'";
                                                        }
                                                        if (isset($_GET['working_type']) && !empty($_GET['working_type'])) {
                                                            $working_type = isset($_GET['working_type']) && $_GET['working_type'] == 'Growing_Caring' ? 'Growing & Caring' : $_GET['working_type'];
                                                            $where_conditions[] = "lw.phase = '$working_type'";
                                                        }
                                                        // Construct WHERE SQL statement
                                                        $where_sql = '';
                                                        if (count($where_conditions) > 0) {
                                                            $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                        }

                                                        // SQL query to fetch data from the lot_gcs_workers and lot_gcs tables
                                                   $sql = "SELECT lw.worker_id, lw.lot_no, lw.worker_name, lw.working_hours, lw.working_date, lw.phase, lg.tray_size, lg.tray_qty, lg.lot_gcs_id, lgm.unit
                                                                    FROM lot_gcs__worker lw 
                                                                    LEFT JOIN lot_gcs lg ON lw.lot_gcs_id = lg.lot_gcs_id 
                                                                    LEFT JOIN lot_gcs__mapping lgm ON lg.lot_gcs_id = lgm.lot_gcs_id  
                                                                        $where_sql 
                                                                    ORDER BY lw.worker_name, lw.working_date DESC";

                                                        $result = $conn->query($sql);

                                                        // Check if there are any rows returned
                                                        if ($result->num_rows > 0) {
                                                            $sr_no = 1;
                                                            while ($row = $result->fetch_assoc()) {
                                                                // Format the working date
                                                                $formatted_working_date = date('d-M-Y', strtotime($row['working_date']));
                                                                $row['working_date'] = $formatted_working_date;
                                                    ?>
                                                                <tr>
                                                                    <td><?= $sr_no ?></td>
                                                                    <td><?= $row['working_date'] ?></td>
                                                                    <td><?= $row['worker_name'] ?></td>
                                                                    <td><?= $row['lot_no'] ?></td>
                                                                    <td><?= $row['working_hours'] ?></td>
                                                                    <td><?= $row['phase'] ?></td>
                                                                    <td><?= $row['unit'] ?></td>
                                                                </tr>
                                                    <?php
                                                                $sr_no++;
                                                            }
                                                        } else {
                                                            // No data found message
                                                            echo "<tr><td colspan='8'>No data found</td></tr>";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='8'>Please apply filters to see the worker report.</td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php
                    } ?>
                    <?php
                    $ForSowinCheck = isset($_GET['working_type']) ? $_GET['working_type'] == 'Sowing' || $_GET['working_type'] == '' : '';
                    if ($ForSowinCheck) {
                    ?>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 style="text-align: center;"><b>Worker Summary List</b></h3>
                                        <h5 style="text-align: center;">(Sowing)</h5>
                                        <h6 style="text-align: center;">
                                            <?php
                                            if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
                                                echo 'from ' . date('d-M-Y', strtotime($_GET['from_date'])) . ' to ' . date('d-M-Y', strtotime($_GET['to_date']));
                                            } else if (isset($_GET['order_status']) && !empty($_GET['order_status']) && $_GET['order_status'] != 'All') {
                                                echo '(' . htmlspecialchars($_GET['order_status']) . ')';
                                            }
                                            ?>
                                        </h6>
                                        <div class="table-responsive">
                                            <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example3">
                                                <thead>
                                                    <tr>
                                                        <th>Sr no</th>
                                                        <th>Date</th>
                                                        <th>Worker Name</th>
                                                        <th>Lot Numbers</th>
                                                        <th>Working Hours</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Check if any filter is set
                                                    $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']);

                                                    if ($filters_applied) {
                                                        $where_conditions = [];

                                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                            $from_date = $_GET['from_date'];
                                                            $where_conditions[] = "lw.working_date >= '$from_date'";
                                                        }

                                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                            $to_date = $_GET['to_date'];
                                                            $where_conditions[] = "lw.working_date <= '$to_date'";
                                                        }
                                                        if (isset($_GET['worker_name']) && !empty($_GET['worker_name'])) {
                                                            $worker_name = $_GET['worker_name'];
                                                            $where_conditions[] = "lw.worker_name = '$worker_name'";
                                                        }
                                                        if (isset($_GET['working_type']) && !empty($_GET['working_type'])) {
                                                            $working_type = isset($_GET['working_type']) && $_GET['working_type'] == 'Growing_Caring' ? 'Growing & Caring' : $_GET['working_type'];
                                                            $where_conditions[] = "lw.lot_status = '$working_type'"; // Changed to lot_status
                                                        }

                                                        // Construct WHERE SQL statement
                                                        $where_sql = '';
                                                        if (count($where_conditions) > 0) {
                                                            $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                        }

                                                        // SQL query to fetch data from the lot_sg__worker table and lot_sg table
                                                        $sql = "SELECT 
                                                                    lw.worker_id,
                                                                    lw.lot_no,
                                                                    lw.worker_name,
                                                                    lw.working_hr,
                                                                    lw.working_date,
                                                                    lw.lot_status
                                                                FROM 
                                                                    lot_sg__worker lw
                                                                $where_sql
                                                                ORDER BY lw.worker_name, lw.working_date";

                                                        $result = $conn->query($sql);

                                                        // Check if there are any rows returned
                                                        if ($result->num_rows > 0) {
                                                            $workers_data = [];

                                                            while ($row = $result->fetch_assoc()) {
                                                                $worker_name = $row['worker_name'];
                                                                // Format the working date
                                                                $formatted_working_date = date('d-M-Y', strtotime($row['working_date']));
                                                                $working_date  = $formatted_working_date;

                                                                $lot_no = $row['lot_no'];
                                                                $working_hours = $row['working_hr'];


                                                                // Group by worker and working date
                                                                if (!isset($workers_data[$worker_name][$working_date])) {
                                                                    $workers_data[$worker_name][$working_date] = [
                                                                        'lot_nos' => [],
                                                                        'half_days' => 0, // Counter for Half Day records
                                                                        'full_day_flag' => false
                                                                    ];
                                                                }
                                                                // Append the lot number to the lot_nos array
                                                                $workers_data[$worker_name][$working_date]['lot_nos'][] = $lot_no;

                                                                // Check if the worker has worked a Full Day or Half Day
                                                                if (strtolower($working_hours) == 'full day') {
                                                                    $workers_data[$worker_name][$working_date]['full_day_flag'] = true;
                                                                } else {
                                                                    // Increment half day count
                                                                    $workers_data[$worker_name][$working_date]['half_days']++;
                                                                }
                                                            }

                                                            // Now display the summary table
                                                            $sr_no = 1;
                                                            foreach ($workers_data as $worker_name => $dates) {
                                                                foreach ($dates as $working_date => $data) {
                                                                    // Determine the working hours
                                                                    if ($data['full_day_flag'] || $data['half_days'] >= 2) {
                                                                        // Full Day if there is a Full Day or if there are 2 or more Half Days
                                                                        $working_hours = 'Full Day';
                                                                    } else {
                                                                        // Otherwise, if there is only 1 Half Day
                                                                        $working_hours = 'Half Day';
                                                                    }
                                                                    // Join lot numbers by commas
                                                                    $lot_nos = implode(', ', $data['lot_nos']);

                                                                    // Display each worker's summary
                                                                    echo "<tr>
                                                                                <td>{$sr_no}</td>
                                                                                <td>{$working_date}</td>
                                                                                <td>{$worker_name}</td>
                                                                                <td>{$lot_nos}</td>
                                                                                <td>{$working_hours}</td>
                                                                            </tr>";
                                                                    $sr_no++;
                                                                }
                                                            }
                                                        } else {
                                                            // No data found message
                                                            echo "<tr><td colspan='5'>No data found</td></tr>";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='5'>Please apply filters to see the worker report.</td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <div class="row">
                            <div class="col-md-12">
                                <!-- Worker List Card -->
                                <div class="card mb-3">
                                    <div class="card-body">
                                        <h3 style="text-align: center;"><b>Worker List</b></h3>
                                        <h5 style="text-align: center;">(Sowing Workers)</h5>

                                        <div class="table-responsive">
                                            <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example4">
                                                <thead>
                                                    <tr>
                                                        <th>Sr no</th>
                                                        <th>Working Date</th>
                                                        <th>Worker Name</th>
                                                        <th>Lot No</th>
                                                        <th>Working Hours</th>
                                                        <th>Working Type</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    // Check if any filter is set
                                                    $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || isset($_GET['lot_no']);

                                                    if ($filters_applied) {
                                                        $where_conditions = [];

                                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                            $from_date = $_GET['from_date'];
                                                            $where_conditions[] = "lw.working_date >= '$from_date'";
                                                        }

                                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                            $to_date = $_GET['to_date'];
                                                            $where_conditions[] = "lw.working_date <= '$to_date'";
                                                        }

                                                        if (isset($_GET['lot_no']) && !empty($_GET['lot_no'])) {
                                                            $lot_no = $_GET['lot_no'];
                                                            $where_conditions[] = "lw.lot_no = '$lot_no'";
                                                        }

                                                        if (isset($_GET['worker_name']) && !empty($_GET['worker_name'])) {
                                                            $worker_name = $_GET['worker_name'];
                                                            $where_conditions[] = "lw.worker_name = '$worker_name'";
                                                        }

                                                        // Construct WHERE SQL statement
                                                        $where_sql = '';
                                                        if (count($where_conditions) > 0) {
                                                            $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                        }

                                                        // SQL query to fetch data from the lot_sg__worker table and lot_sg table
                                                        $sql = "SELECT lw.worker_id, lw.lot_no, lw.worker_name, lw.working_hr, lw.working_date, lw.lot_status, ls.item_name
                                        FROM lot_sg__worker lw
                                        LEFT JOIN lot_sg ls ON lw.lot_sg_id = ls.lot_sg_id 
                                        $where_sql
                                        ORDER BY lw.working_date DESC";

                                                        $result = $conn->query($sql);

                                                        // Check if there are any rows returned
                                                        if ($result->num_rows > 0) {
                                                            $sr_no = 1;
                                                            while ($row = $result->fetch_assoc()) {
                                                                // Format the working date
                                                                $formatted_working_date = date('d-M-Y', strtotime($row['working_date']));
                                                                $row['working_date'] = $formatted_working_date;
                                                    ?>
                                                                <tr>
                                                                    <td><?= $sr_no ?></td>
                                                                    <td><?= $row['working_date'] ?></td>
                                                                    <td><?= $row['worker_name'] ?></td>
                                                                    <td><?= $row['lot_no'] ?></td>
                                                                    <td><?= $row['working_hr'] ?></td>
                                                                    <td><?= $row['lot_status'] ?></td>
                                                                </tr>
                                                    <?php
                                                                $sr_no++;
                                                            }
                                                        } else {
                                                            // No data found message
                                                            echo "<tr><td colspan='6'>No data found</td></tr>";
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='6'>Please apply filters to see the worker report.</td></tr>";
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    <?php
                    } else {
                        echo '';
                    } ?>


                </div>
                <!-- /.card-body -->
            </div>
        </div>
</div>
</div>
</section>
</div>

<?php require('includes/footer.php'); ?>

<script src="ajax/store/update_status.js"></script>
<script src="ajax/store/manage_job.js"></script>
<script src="ajax/store/delete_item_master.js"></script>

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

    $(document).ready(function() {

        $(document).on('click', '.order_details', function() {
            var order_id = $(this).data('orderid');
            // Set order_id attribute for Generate Invoice button
            $('.generate_invoice').attr('data-orderid', order_id);
            console.log('order_id', order_id);
            // Perform AJAX request to fetch order details
            $.ajax({
                type: "POST",
                url: "actions/store/fetch_order_details.php",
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

                    switch (response.order_status) {
                        case 'New Order':
                            badgeClass = 'badge-primary';
                            break;
                        case 'Processing-S&G':
                            badgeClass = 'badge-warning';
                            break;
                        case 'Processing-G&C':
                            badgeClass = 'badge-secondary';
                            break;
                        case 'Billed':
                            badgeClass = 'badge-info';
                            break;
                        case 'Dispatched':
                            badgeClass = 'badge-dispatched'; // Custom class for powder blue color
                            badgeStyle = 'background-color: #B0E0E6; color: black;'; // Inline style
                            break;
                        case 'Delivered':
                            badgeClass = 'badge-success';
                            break;
                        case 'Completed':
                            badgeClass = 'badge-completed'; // Custom class for light green color
                            badgeStyle = 'background-color: #90EE90; color: white;'; // Inline style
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
            url: 'actions/store/fetch_items.php', // Replace with the URL of your PHP script to fetch items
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