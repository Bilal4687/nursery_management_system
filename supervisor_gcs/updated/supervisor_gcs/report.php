    <?php
    $current_page = "Growing & Sorting Activity Report";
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
                    <div class="col-md-12">
                        <h1 class="m-0 text-center"><b>Growing & Sorting Report</b></h1>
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
                                    <div class="row mb-3 align-items-center">
                                        <div class="col-md-3">
                                            <label for="from_date">From Date</label>
                                            <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="to_date">To Date</label>
                                            <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
                                        </div>
                                        <div class="col-md-2">
                                            <label for="lot_status">Status</label>
                                            <select name="lot_status" id="lot_status" class="custom-select">
                                                <option selected disabled value="Select">Select</option>
                                                <option value="All" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All') ? 'selected' : '' ?>>All</option>
                                                <option value="Shifted" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Shifted') ? 'selected' : '' ?>>Shifted</option>
                                                <option value="Growing_Done" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_Done') ? 'selected' : '' ?>>Ready To Sorting</option>
                                                <option value="Sorting_In_Progress" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sorting_In_Progress') ? 'selected' : '' ?>>Sorting Done</option>
                                                <!-- <option value="Ready_To_Dispatch" <?= (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Ready_To_Dispatch') ? 'selected' : '' ?>>Ready To Dispatch</option> -->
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

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-12 mb-3">


                                            <div class="d-flex justify-content-center align-items-center">
                                                <div class="d-flex align-items-center">
                                                    <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                                    <div class="text-center">
                                                        <h3 style="margin: 0;">
                                                            <b>Growing & Sorting Report</b>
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

                                <!-- ShiftedStatus Table  -->

                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- Lots List Card for lot_gcs -->
                                        <?php

                                        if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Shifted') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                        ?>
                                            <div class="card mt-0">
                                                <div class="card-body">
                                                    <h3 class="h5"><b>List of Shifted Tray</b></h3>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;">
                                                            <thead>
                                                                <tr>
                                                                    <th>sr no</th>
                                                                    <th>Sowing Date</th>
                                                                    <th>Variety</th>
                                                                    <th>Lot Number</th>
                                                                    <th>Location</th>
                                                                    <th>Bed No</th>
                                                                    <th>Tray Quantity</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $sv_sr_no = 1;
                                                                // Check if any filter is set
                                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                                // Initialize where conditions array
                                                                $or_conditions = ["(gcsm.lot_gcs_mapping_status = 'Growing In Progress' OR gcsm.lot_gcs_mapping_status = 'Growing Done')", "gcsm.unit = '{$_SESSION['unit']}'", "gcsb.unit = '{$_SESSION['unit']}'"];
                                                                $and_conditions = ["gcsw.phase = 'Growing & Caring'"];

                                                                if ($filters_applied) {
                                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                        $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                        $or_conditions[] = "gcsm.created_at >= '$from_date'";
                                                                    }

                                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                        $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                        $or_conditions[] = "gcsm.created_at <= '$to_date'";
                                                                    }

                                                                    $where_sql = '';
                                                                    if (count($or_conditions) > 0) {
                                                                        $where_sql .= 'WHERE ' . implode(' AND ', $or_conditions);
                                                                    }
                                                                }

                                                                $sql = "SELECT 
                                                                            gcsm.lot_gcs_id, 
                                                                            gcsm.unit, 
                                                                            gcsm.temp_qty, 
                                                                            gcsm.qty, 
                                                                            gcsm.lot_gcs_mapping_status, 
                                                                            gcsm.updated_at, 
                                                                            gcsm.created_at, 
                                                                            gcs.item_id, 
                                                                            gcs.lot_no, 
                                                                            gcs.sowing_date, 
                                                                            gcs.lot_stored_in_shed, 
                                                                            im.item_name, 
                                                                            im.category_id, 
                                                                            ic.category_name,
                                                                            GROUP_CONCAT(DISTINCT gcsb.bed_no ORDER BY gcsb.bed_no SEPARATOR ', ') AS bed_numbers, 
                                                                            GROUP_CONCAT(DISTINCT gcsw.worker_name ORDER BY gcsw.worker_name SEPARATOR ', ') AS worker_names 
                                                                        FROM 
                                                                            lot_gcs__mapping gcsm
                                                                        LEFT JOIN 
                                                                            lot_gcs gcs ON gcsm.lot_gcs_id = gcs.lot_gcs_id
                                                                        LEFT JOIN 
                                                                            items_master im ON gcs.item_id = im.item_id
                                                                        LEFT JOIN 
                                                                            items_categories ic ON im.category_id = ic.category_id
                                                                        LEFT JOIN 
                                                                            lot_gcs__beds gcsb ON gcsm.lot_gcs_id = gcsb.lot_gcs_id
                                                                        LEFT JOIN 
                                                                            lot_gcs__worker gcsw ON gcsm.lot_gcs_id = gcsw.lot_gcs_id
                                                                        $where_sql
                                                                        GROUP BY 
                                                                            gcsm.lot_gcs_id, 
                                                                            gcsm.unit, 
                                                                            gcsm.temp_qty, 
                                                                            gcsm.qty, 
                                                                            gcsm.lot_gcs_mapping_status, 
                                                                            gcsm.updated_at, 
                                                                            gcs.item_id, 
                                                                            im.item_name, 
                                                                            im.category_id, 
                                                                            ic.category_name";

                                                                $result = $conn->query($sql);
                                                                $totalTrayCount = 0;

                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['updated_at']));
                                                                        $row['updated_at'] = $formatted_order_date;
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                                        $row['sowing_date'] = $formatted_order_date;
                                                                        $totalTrayCount += $row['qty'];
                                                                ?>
                                                                        <tr>
                                                                            <td style="padding: 0; margin: 0;"><?= $sv_sr_no++ ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= $row['sowing_date'] ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= $row['item_name'] ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= $row['lot_no'] ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= $row['lot_stored_in_shed'] ?></td>
                                                                            <td style="padding: 0; margin: 0;">
                                                                                <?php
                                                                                $bed_numbers = explode(', ', $row['bed_numbers']); // Convert the string to an array
                                                                                $formatted_bed_numbers = '';
                                                                                foreach ($bed_numbers as $index => $bed_number) {
                                                                                    if ($index > 0 && $index % 5 == 0) {
                                                                                        $formatted_bed_numbers .= '<br>'; // Add a line break after every 4th value
                                                                                    }
                                                                                    $formatted_bed_numbers .= $bed_number;
                                                                                    if ($index < count($bed_numbers) - 1) {
                                                                                        $formatted_bed_numbers .= ', '; // Add a comma after each value except the last one
                                                                                    }
                                                                                }
                                                                                echo $formatted_bed_numbers;
                                                                                ?>
                                                                            </td>

                                                                            <!-- <td style="padding: 0; margin: 0;"><?= str_replace(', ', '<br>', $row['bed_numbers']) ?></td> -->
                                                                            <td style="padding: 0; margin: 0;"><?= $row['qty'] ?></td>
                                                                            <td style="padding: 0; margin: 0;">
                                                                                <?php
                                                                                $status = $row['lot_gcs_mapping_status'];
                                                                                $badge_class = ($status == 'Growing Done') ? 'badge-warning' : 'badge-warning';
                                                                                ?>
                                                                                <span class="badge <?= $badge_class ?>"><?= $status == 'Growing Done' || $status == 'Growing In Progress' ? 'Shifted' : 'Shifted' ?></span>
                                                                            </td>
                                                                        </tr>
                                                                <?php
                                                                    }
                                                                    echo "<tr>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td><b>Total</b></td>
                                                                            <td></td>
                                                                            <td></td>
                                                                            <td><b>$totalTrayCount<b></td>
                                                                            <td></td>
                                                                        </tr>";
                                                                } else {
                                                                    echo "<tr><td colspan='8'>No data found</td></tr>";
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>


                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <h3 style="margin-top: 10px;" class="h5"><b>Shifting Activity Workers</b></h3>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;">
                                                            <thead>
                                                                <tr>
                                                                    <th>sr no</th>
                                                                    <th>Worker Name</th>
                                                                    <th>Hours</th>
                                                                    <th>Unit No</th>
                                                                    <th>Lot No</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $SW_sr_no = 1;
                                                                // Check if any filter is set
                                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                                // Initialize where conditions array
                                                                $where_conditions = ["(gcsm.lot_gcs_mapping_status = 'Growing In Progress' OR gcsm.lot_gcs_mapping_status = 'Growing Done')", "gcsw.phase = 'Growing & Caring'", "gcsm.unit = '{$_SESSION['unit']}'"];

                                                                if ($filters_applied) {
                                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                        $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                        $where_conditions[] = "gcsm.created_at >= '$from_date'";
                                                                    }

                                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                        $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                        $where_conditions[] = "gcsm.created_at <= '$to_date'";
                                                                    }

                                                                    $where_sql = '';
                                                                    if (count($where_conditions) > 0) {
                                                                        $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                                    }

                                                                    $sql = "SELECT 
                                                                        gcsm.lot_gcs_id, 
                                                                        gcsm.updated_at, 
                                                                        gcsm.created_at, 
                                                                        gcsm.unit AS tray_qty,
                                                                        gcsm.lot_gcs_mapping_status AS lot_status, 
                                                                        gcs.date_of_movement_crop, 
                                                                        gcs.lot_no, 
                                                                        gcs.lot_stored_in_shed, 
                                                                        gcsw.worker_name, 
                                                                        gcsw.phase,  
                                                                        gcsw.working_hours  
                                                                    FROM 
                                                                        lot_gcs__mapping gcsm
                                                                    LEFT JOIN 
                                                                        lot_gcs gcs ON gcsm.lot_gcs_id = gcs.lot_gcs_id 
                                                                    LEFT JOIN 
                                                                        lot_gcs__worker gcsw ON gcsm.lot_gcs_id = gcsw.lot_gcs_id 
                                                                    $where_sql
                                                                    ORDER BY 
                                                                        gcsm.lot_gcs_id, 
                                                                        gcsw.worker_name";

                                                                    $result = $conn->query($sql);

                                                                    if ($result->num_rows > 0) {
                                                                        while ($row = $result->fetch_assoc()) {
                                                                            $formatted_order_date = date('d-M-Y', strtotime($row['updated_at']));
                                                                            $row['updated_at'] = $formatted_order_date;
                                                                ?>
                                                                            <tr>
                                                                                <td style="padding: 0; margin: 0;"><?= $SW_sr_no++ ?></td>
                                                                                <td style="padding: 0; margin: 0;"><?= $row['worker_name'] ?></td>
                                                                                <td style="padding: 0; margin: 0;"><?= $row['working_hours'] ?></td>
                                                                                <!-- <td style="padding: 0; margin: 0;"><?= $row['lot_stored_in_shed'] ?></td> -->
                                                                                <td style="padding: 0; margin: 0;"><?= $_SESSION['unit'] ?></td>
                                                                                <td style="padding: 0; margin: 0;"><?= $row['lot_no'] ?></td>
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




                                    </div>
                                </div>

                                <!-- ShiftedStatus Table  Ended -->
                                <!-- GrowingDoneStatus Table  Started -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <!-- Lots List Card for lot_gcs -->
                                        <?php

                                        if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_In_Progress') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'Growing_Done') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                        ?>
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <h3 style="margin-top: 10px;" class="h5"><b>List Of Ready To Sorting</b></h3>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;">
                                                            <thead>
                                                                <tr>
                                                                    <th>sr no</th>
                                                                    <th>Sowing Date</th>
                                                                    <th>Variety</th>
                                                                    <th>Lot Number</th>
                                                                    <th>Tray Quantity</th>
                                                                    <!-- <th>Date Of Movement</th> -->
                                                                    <th>Location</th>
                                                                    <th>Bed No</th>
                                                                    <!-- <th>Workers Name</th> -->
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $GD_srno = 1;
                                                                // Check if any filter is set
                                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                                // Initialize where conditions array
                                                                $where_conditions = ["gcsm.lot_gcs_mapping_status = 'Growing Done'", "gcsm.unit = '{$_SESSION['unit']}'", "gcsb.unit = '{$_SESSION['unit']}'"];

                                                                if ($filters_applied) {
                                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                        $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                        $where_conditions[] = "gcsm.updated_at >= '$from_date'";
                                                                    }

                                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                        $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                        $where_conditions[] = "gcsm.updated_at <= '$to_date'";
                                                                    }
                                                                }

                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }

                                                                $sql = "SELECT 
                                                                            gcsm.lot_gcs_id, 
                                                                            gcsm.unit, 
                                                                            gcsm.qty AS tray_qty, 
                                                                            gcsm.lot_gcs_mapping_status, 
                                                                            gcsm.updated_at, 
                                                                            gcs.sowing_date, 
                                                                            gcs.date_of_movement_crop, 
                                                                            gcs.transfered_to_shed, 
                                                                            gcs.lot_no, 
                                                                            im.item_name, 
                                                                            GROUP_CONCAT(DISTINCT gcsb.bed_no ORDER BY gcsb.bed_no SEPARATOR ', ') AS bed_numbers,
                                                                            GROUP_CONCAT(DISTINCT gcsw.worker_name ORDER BY gcsw.worker_name SEPARATOR ', ') AS worker_names
                                                                        FROM 
                                                                            lot_gcs__mapping gcsm
                                                                        LEFT JOIN 
                                                                            lot_gcs gcs ON gcsm.lot_gcs_id = gcs.lot_gcs_id
                                                                        LEFT JOIN 
                                                                            items_master im ON gcs.item_id = im.item_id
                                                                        LEFT JOIN 
                                                                            lot_gcs__beds gcsb ON gcsm.lot_gcs_id = gcsb.lot_gcs_id
                                                                        LEFT JOIN 
                                                                            lot_gcs__worker gcsw ON gcsm.lot_gcs_id = gcsw.lot_gcs_id
                                                                        $where_sql
                                                                        GROUP BY 
                                                                            gcsm.lot_gcs_id, 
                                                                            gcsm.unit, 
                                                                            gcsm.temp_qty, 
                                                                            gcsm.lot_gcs_mapping_status, 
                                                                            gcsm.updated_at, 
                                                                            gcs.sowing_date, 
                                                                            gcs.date_of_movement_crop, 
                                                                            gcs.transfered_to_shed, 
                                                                            gcs.lot_no, 
                                                                            im.item_name";

                                                                $result = $conn->query($sql);
                                                                $totalTrayCount = 0;
                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['updated_at']));
                                                                        $row['updated_at'] = $formatted_order_date;
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                                        $row['sowing_date'] = $formatted_order_date;
                                                                        $totalTrayCount += $row['tray_qty'];
                                                                ?>
                                                                        <tr>
                                                                            <td><?= $GD_srno++ ?></td>
                                                                            <td><?= $row['sowing_date'] ?></td>
                                                                            <td><?= $row['item_name'] ?></td>
                                                                            <td><?= $row['lot_no'] ?></td>
                                                                            <td><?= $row['tray_qty'] ?></td>
                                                                            <!-- <td><?= $row['date_of_movement_crop'] ?></td> -->
                                                                            <td><?= $_SESSION['unit'] ?></td>
                                                                            <td style="padding: 0; margin: 0;">
                                                                                <?php
                                                                                $bed_numbers = explode(', ', $row['bed_numbers']); // Convert the string to an array
                                                                                $formatted_bed_numbers = '';
                                                                                foreach ($bed_numbers as $index => $bed_number) {
                                                                                    if ($index > 0 && $index % 5 == 0) {
                                                                                        $formatted_bed_numbers .= '<br>'; // Add a line break after every 4th value
                                                                                    }
                                                                                    $formatted_bed_numbers .= $bed_number;
                                                                                    if ($index < count($bed_numbers) - 1) {
                                                                                        $formatted_bed_numbers .= ', '; // Add a comma after each value except the last one
                                                                                    }
                                                                                }
                                                                                echo $formatted_bed_numbers;
                                                                                ?>
                                                                            </td>

                                                                            <!-- <td><?= str_replace(',', '<br>', $row['bed_numbers']) ?></td> -->
                                                                            <!-- <td><?= str_replace(',', '<br>', $row['worker_names']) ?></td> -->
                                                                            <td>
                                                                                <?php
                                                                                $status = $row['lot_gcs_mapping_status'];
                                                                                $badge_class = '';
                                                                                if ($status == 'Growing Done') {
                                                                                    $badge_class = 'badge-primary';
                                                                                    $status = 'Ready To Sorting';
                                                                                } else {
                                                                                    $badge_class = 'badge-light';
                                                                                }
                                                                                ?>
                                                                                <span class="badge text-light" style="background-color : #007bff96"><?= $status ?></span>
                                                                            </td>
                                                                        </tr>
                                                                <?php
                                                                    }
                                                                    echo "<tr>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td><b>Total</b></td>
                                                                        <td><b>$totalTrayCount<b></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                        <td></td>
                                                                    </tr>";
                                                                } else {
                                                                    echo "<tr><td colspan='8'>No data found</td></tr>";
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

                                        <!-- Filtered Ready To Dispatch for lot_sorting Started-->
                                        <?php if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Ready_To_Dispatch') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All1')) {

                                        ?>

                                            <!-- Lots List Card for lot_sorting -->
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <h3 style="margin-top: 10px;" class="h5"><b>Ready To Dispatch List</b></h3>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example2">
                                                            <thead>
                                                                <tr>


                                                                    <th>Variety</th>
                                                                    <th>Lot Number</th>
                                                                    <th>Tray Size</th>
                                                                    <th>Tray Taken</th>
                                                                    <th>Quality A</th>
                                                                    <th>Quality B</th>
                                                                    <th>Wastage</th>
                                                                    <th>Stock</th>
                                                                    <th>Sorting Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                // Check if any filter is set
                                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                                // Initialize where conditions array
                                                                $where_conditions = ["sorting.lot_status = 'Ready To Dispatch'"];

                                                                if ($filters_applied) {
                                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                        $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                        $where_conditions[] = "sorting.updated_at >= '$from_date'";
                                                                    }

                                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                        $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                        $where_conditions[] = "sorting.updated_at <= '$to_date'";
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

                                                                    $result = $conn->query($sql);

                                                                    if ($result->num_rows > 0) {
                                                                        while ($row = $result->fetch_assoc()) {
                                                                            $formatted_order_date = date('d-M-Y', strtotime($row['date_sorted']));
                                                                            $row['date_sorted'] = $formatted_order_date;
                                                                ?>
                                                                            <tr>
                                                                                <!-- <td><?= $row['sorting_id'] ?></td> -->
                                                                                <!-- <td><?= $row['date_sorted'] ?></td> -->
                                                                                <td><?= $row['item_name'] ?></td>
                                                                                <td><?= $row['lot_no'] ?></td>
                                                                                <td><?= $row['tray_size'] ?></td>
                                                                                <td><?= $row['tray_taken'] ?></td>
                                                                                <td><?= $row['quality_a'] ?></td>
                                                                                <td><?= $row['quality_b'] ?></td>
                                                                                <td><?= $row['wastage'] ?></td>
                                                                                <td><?= $row['quality_a'] ?></td>
                                                                                <td>
                                                                                    <?php
                                                                                    $status = $row['lot_status'];
                                                                                    $badge_class = $status == 'Ready To Dispatch' ? 'badge-success' : 'badge-light';
                                                                                    ?>
                                                                                    <span class="badge <?= $badge_class ?>"><?= $status ?></span>
                                                                                </td>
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
                                        <!-- Filtered Ready To Dispatch for lot_sorting Ended -->

                                        <!-- Filtered Ready To Dispatch for lot_sorting Started-->
                                        <?php if ((isset($_GET['lot_status']) && $_GET['lot_status'] == 'Sorting_In_Progress') || (isset($_GET['lot_status']) && $_GET['lot_status'] == 'All')) {

                                        ?>

                                            <!-- Lots List Card for lot_sorting -->
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <h3 style="margin-top: 10px;" class="h5"><b>Sorting Detail</b></h3>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example2">
                                                            <thead>
                                                                <tr>
                                                                    <!-- <th>Id</th>
                                                                    <th>Date</th> -->
                                                                    <th>Sr no</th>
                                                                    <th>Variety</th>
                                                                    <th>Lot Number</th>
                                                                    <!-- <th>Location</th> -->
                                                                    <th>Tray Size</th>
                                                                    <th>Tray Taken</th>
                                                                    <th>Quality A</th>
                                                                    <th>Quality B</th>
                                                                    <th>Wastage</th>
                                                                    <th>Status</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $srno = 1;

                                                                // Check if any filter is set
                                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                                // Initialize where conditions array
                                                                $where_conditions = ["(sorting.lot_status = 'Ready To Dispatch' OR sorting.lot_status = 'Sorting In Progress')", "sorting.supervisor_gcs_id = '{$_SESSION['user_id']}'"];

                                                                if ($filters_applied) {
                                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                        $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                        $where_conditions[] = "sorting.updated_at >= '$from_date'";
                                                                    }

                                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                        $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                        $where_conditions[] = "sorting.updated_at <= '$to_date'";
                                                                    }
                                                                }

                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }

                                                                $sql = "SELECT 
                                                                        sorting.sorting_id, 
                                                                        sorting.tray_taken, 
                                                                        sorting.tray_size, 
                                                                        sorting.date_sorted, 
                                                                        sorting.quality_a, 
                                                                        sorting.quality_b, 
                                                                        sorting.wastage, 
                                                                        sorting.lot_status, 
                                                                        im.item_name, 
                                                                        gcs.item_id, 
                                                                        gcs.lot_no, 
                                                                        gcs.transfered_to_shed
                                                                    FROM 
                                                                        lot_sorting sorting 
                                                                    LEFT JOIN 
                                                                        lot_gcs gcs ON sorting.lot_gcs_id = gcs.lot_gcs_id
                                                                    LEFT JOIN 
                                                                        items_master im ON gcs.item_id = im.item_id 
                                                                    $where_sql";

                                                                $result = $conn->query($sql);
                                                                $totalTrayCount = 0;
                                                                $QualityACount = 0;
                                                                $QualityBCount = 0;
                                                                $WastageCount = 0;

                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['date_sorted']));
                                                                        $row['date_sorted'] = $formatted_order_date;
                                                                        // Update totals
                                                                        $totalTrayCount += $row['tray_taken'];
                                                                        $QualityACount += $row['quality_a'];
                                                                        $QualityBCount += $row['quality_b'];
                                                                        $WastageCount += $row['wastage'];
                                                                ?>
                                                                        <tr>
                                                                            <td><?= $srno++; ?></td>
                                                                            <td><?= $row['item_name'] ?></td>
                                                                            <td><?= $row['lot_no'] ?></td>
                                                                            <!-- <td><?= $row['transfered_to_shed'] ?></td> -->
                                                                            <td><?= $row['tray_size'] ?></td>
                                                                            <td><?= $row['tray_taken'] ?></td>
                                                                            <td><?= $row['quality_a'] ?></td>
                                                                            <td><?= $row['quality_b'] ?></td>
                                                                            <td><?= $row['wastage'] ?></td>
                                                                            <td>
                                                                                <?php
                                                                                $status = $row['lot_status'];
                                                                                if ($status == 'Ready To Dispatch' || $status == 'Sorting In Progress') {
                                                                                    $status = 'Sorting Done';
                                                                                }
                                                                                $badge_class = $status == 'Sorting Done' ? 'badge-success' : 'badge-light';
                                                                                ?>
                                                                                <span class="badge badge-success"><?= $status ?></span>
                                                                            </td>
                                                                        </tr>
                                                                <?php
                                                                    }
                                                                    echo "<tr>
                <td></td>
                <td></td>
                <td></td>
                <td><b>Total</b></td>
                <td><b><b></td>
                <td><b>$QualityACount<b></td>
                <td><b><b></td>
                <td><b>$WastageCount<b></td>
                <td></td>
            </tr>";
                                                                } else {
                                                                    echo "<tr><td colspan='10'>No data found</td></tr>";
                                                                }
                                                                ?>
                                                            </tbody>

                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card mb-3">
                                                <div class="card-body">
                                                    <h3 style="margin-top: 10px;" class="h5"><b>Sorting Activity Workers </b></h3>
                                                    <div class="table-responsive">
                                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sr no</th>
                                                                    <th>Worker Name</th>
                                                                    <th>Hours</th>
                                                                    <th>Unit No</th>
                                                                    <th>Lot No</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $srno_for_worker = 1;

                                                                // Check if any filter is set
                                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['lot_status']) && $_GET['lot_status'] != 'Select');

                                                                // Initialize where conditions array
                                                                $where_conditions = ["(sr.lot_status = 'Ready To Dispatch' OR sr.lot_status = 'Sorting In Progress')", "gcsw.phase = 'Sorting'", "sr.supervisor_gcs_id = '{$_SESSION['user_id']}'"];

                                                                if ($filters_applied) {
                                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                                        $from_date = $_GET['from_date'] . ' 00:00:00';
                                                                        $where_conditions[] = "sr.updated_at >= '$from_date'";
                                                                    }

                                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                                        $to_date = $_GET['to_date'] . ' 23:59:59';
                                                                        $where_conditions[] = "sr.updated_at <= '$to_date'";
                                                                    }
                                                                }

                                                                $where_sql = '';
                                                                if (count($where_conditions) > 0) {
                                                                    $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                                }

                                                                $sql = "SELECT 
                    sr.sorting_id, 
                    sr.lot_gcs_id, 
                    sr.updated_at, 
                    gcsw.worker_name, 
                    gcsw.phase, 
                    gcsw.working_hours, 
                    gcs.transfered_to_shed, 
                    gcs.lot_no 
                FROM 
                    lot_sorting sr 
                LEFT JOIN 
                    lot_gcs gcs ON sr.lot_gcs_id = gcs.lot_gcs_id 
                LEFT JOIN 
                    lot_gcs__worker gcsw ON sr.sorting_id = gcsw.sorting_id 
                $where_sql
                GROUP BY 
                    sr.sorting_id, 
                    sr.lot_gcs_id, 
                    sr.updated_at, 
                    gcsw.worker_name, 
                    gcsw.phase, 
                    gcsw.working_hours, 
                    gcs.transfered_to_shed, 
                    gcs.lot_no";

                                                                $result = $conn->query($sql);

                                                                if ($result->num_rows > 0) {
                                                                    while ($row = $result->fetch_assoc()) {
                                                                        $formatted_order_date = date('d-M-Y', strtotime($row['updated_at']));
                                                                        $row['updated_at'] = $formatted_order_date;
                                                                ?>
                                                                        <tr>
                                                                            <td><?= $srno_for_worker++; ?></td>
                                                                            <!-- <td style="padding: 0; margin: 0;"><?= $row['lot_gcs_id'] ?></td> -->
                                                                            <td style="padding: 0; margin: 0;"><?= $row['worker_name'] ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= $row['working_hours'] ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= $_SESSION['unit'] ?></td>
                                                                            <td style="padding: 0; margin: 0;"><?= $row['lot_no'] ?></td>
                                                                            <!-- <td style="padding: 0; margin: 0;"><?= $row['tray_qty'] ?></td> -->
                                                                        </tr>
                                                                <?php
                                                                    }
                                                                } else {
                                                                    echo "<tr><td colspan='8'>No data found</td></tr>";
                                                                }
                                                                ?>
                                                            </tbody>
                                                        </table>

                                                    </div>
                                                </div>
                                            </div>
                                        <?php
                                        } ?>
                                        <!-- Filtered Ready To Dispatch for lot_sorting Ended -->
                                    </div>
                                </div>

                                <!-- GrowingDoneStatus Table Ended -->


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