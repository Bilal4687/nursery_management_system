<?php
$current_page = "Germination Status Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');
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
                    <h1 class="m-0 text-center"><b>Germination Status Report</b></h1>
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
                                    <div class="col-md-3">
                                        <label for="from_date">From Date</label>
                                        <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="to_date">To Date</label>
                                        <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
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
                                                        <b>Germination Report</b>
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

                                    <div class="card mt-0">
                                        <?php
                                        // Initialize the connection and other variables
                                        $where_conditions = ["sg.lot_status = 'Sowing'"]; // Condition for status Sowing
                                        $filters_applied = false;

                                        if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                            $from_date = $_GET['from_date'] . ' 00:00:00';
                                            $where_conditions[] = "sg.sowing_date >= '$from_date'";
                                            $filters_applied = true;
                                        }

                                        if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                            $to_date = $_GET['to_date'] . ' 23:59:59';
                                            $where_conditions[] = "sg.sowing_date <= '$to_date'";
                                            $filters_applied = true;
                                        }

                                        $where_sql = '';
                                        if (count($where_conditions) > 0) {
                                            $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                        }

                                         $sql = "SELECT sg.sowing_date, im.item_name, sg.packets_size, sg.packets_qty, sg.item_id, sg.tray_item_id, sg.tray_quantity_requested, sg.delivery_date, sg.lot_no, 
                                            im.item_id, im.variation_id, im2.item_id, im2.variation_id AS tray_variation, iv.variation_value, iv.variation_type, sg.lot_status, sg.total_production
                                            FROM lot_sg sg
                                            LEFT JOIN items_master im ON sg.item_id = im.item_id
                                            LEFT JOIN items_master im2 ON sg.tray_item_id = im2.item_id
                                            LEFT JOIN items_variations iv ON iv.variation_id = im2.variation_id
                                            $where_sql";

                                        $result = $conn->query($sql);
                                        $totalProductionCount = 0;

                                        if ($filters_applied && $result->num_rows > 0) {

                                            function timeElapsedmid($sowingDate) {
                                                $now = time();
                                                $sowingTimestamp = strtotime($sowingDate);
                                                $diff = $now - $sowingTimestamp;
                                                $days = floor($diff / (60 * 60 * 24)); // Convert seconds to days
                                            
                                                return $days;
                                            }
                                            
                                            

                                        ?>
                                            <div class="card-body">
                                                <h3 class="h5 text-center"><b>Germination Status List</b></h3>
                                                <div class="table-responsive">
                                                    <table class="table table-sm nowrap" id="">
                                                        <thead>
                                                            <tr>
                                                                <th>#</th>
                                                                <th>Variety Name</th>
                                                                <th>Production Qty</th>
                                                                <th>Tray Qty</th>
                                                                <th>Sowing Date</th>
                                                                <th>Lot No</th>
                                                                <th>Lot Status</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php
                                                            $counter = 1;
                                                            while ($row = $result->fetch_assoc()) {
                                                                        
                                                                $formatted_order_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                                $sowing_date_for_display = $formatted_order_date;
                                                                $totalProductionCount += $row['tray_quantity_requested'] * $row['variation_value'];
                                                            ?>
                                                                <tr>
                                                                    <td><?= $counter++ ?></td>
                                                                    <td><?= $row['item_name'] ?></td>
                                                                    <td><?= $row['total_production'] ?></td>
                                                                    <td><?= $row['tray_quantity_requested'] ?></td>
                                                                    <td><?= $sowing_date_for_display ?></td>
                                                                    <?php

                                                                    // $delivery_date = formatDateRange($row["delivery_date"]);
                                                                    //  echo $delivery_date; 
                                                                    // Function to calculate time elapsed

                                                                
                                                                    
                                                                    // Get time elapsed
                                                                    $timeElapsedname = timeElapsedmid($row['sowing_date']);

                                                                    // Determine text color based on time elapsed
                                                                    if ($timeElapsedname >= 5 && $timeElapsedname <= 7) {
                                                                        $timecolor = "orange";       // Corresponds to yellow badge
                                                                    } elseif ($timeElapsedname >= 8) {
                                                                        $timecolor = "crimson";      // Corresponds to red badge
                                                                    } else {
                                                                        $timecolor = "#a8cf45";      // Corresponds to green badge
                                                                    }


                                                                    ?>
                                                                    <!--</td>-->
                                                                    <td>
                                                                        <span class="badge badge-dark">
                                                                            <?php echo $row["lot_no"]; ?>
                                                                        </span>
                                                                        (
                                                                        <span style="color: <?php echo $timecolor; ?>; font-weight: bold;">
                                                                            <?php $timeElapsed = timeElapsed($row['sowing_date']);
                                                                            echo $timeElapsed; ?>
                                                                        </span>
                                                                        <span style="color: <?php echo $timeElapsedname >= 5 ? ($timeElapsedname >= 8 ? 'crimson' : 'orange') : '#a8cf45'; ?>; font-weight: bold;">
                                                                            <?php echo $row["lot_status"] === 'Sowing' ? 'Under Germination' : $row["lot_status"]; ?>
                                                                        </span>
                                                                        )
                                                                    </td>
                                                                    <td> <span  class="badge badge-success"> <?php echo $row["lot_status"] === 'Sowing' ? 'Under Germination' : $row["lot_status"]; ?></span></td>
                                                                    <!-- <td><button class="btn btn-sm btn-primary">Action</button></td> -->
                                                                </tr>
                                                            <?php
                                                            }
                                                            ?>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        <?php
                                        } else if ($filters_applied) {
                                            echo "<div class='card-body'><p class='text-center'>No records found for the selected dates.</p></div>";
                                        }
                                        ?>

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
    $("#GerminationStatus").DataTable({
        "responsive": false,
        "lengthChange": false,
        "autoWidth": false,
        "ordering": true,
        "order": [
            [0, "desc"]
        ],
        "pageLength": 10000000, // Set default page length to 100
    }).buttons().container().appendTo('#GerminationStatus_wrapper .col-md-6:eq(0)');
</script>