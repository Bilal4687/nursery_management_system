<?php

$current_page = "Available Stock forecast";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');
?>

<style>
    @media print {
        /* Hide DataTables elements during print */
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_paginate,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_sorting {
            display: none !important;
        }

        /* Optionally hide other elements like the filter form */
        #filterForm,
        .action-column {
            display: none;
        }

        /* Ensure the table looks clean */
        .table {
            /* border-collapse: collapse; */
            width: 100%;
        }

        .table th, .table td {
            /* border: 1px solid #000; */
            padding: 8px;
            text-align: left;
        }

        .table thead {
            background-color: #f2f2f2;
        }
    }
</style>
<div class="content-wrapper">

    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Available Stock forecast</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Available Stock forecast</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!-- curve-card -->

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <form id="filterForm" method="GET" action="">
                            <div class="row mb-3 align-items-center">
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
                                            echo '<option value="">Select Variety Name</option>';
                                            while ($row_for_item_names = $result_for_item_names->fetch_assoc()) {
                                                // Check if this item_id matches the selected variety_id from the URL
                                                $selected = (isset($_GET['variety_id']) && $_GET['variety_id'] == $row_for_item_names['item_name']) ? 'selected' : '';
                                                echo '<option value="' . $row_for_item_names['item_name'] . '" ' . $selected . '>' . $row_for_item_names['item_name'] . '</option>';
                                            }
                                        } else {
                                            echo '<option value="">No items available</option>';
                                        }
                                        ?>
                                    </select>

                                </div>

                                <?php
                                // Fetch the DeliveryDate from the URL or set it to the current date
                                $delivery_date = isset($_GET['DeliveryDate']) ? $_GET['DeliveryDate'] : date('Y-m-d');
                                ?>

                                <div class="col-md-2">

                                    <label for="delivery_date">Delivery Date</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <i class="far fa-calendar-alt"></i>
                                            </span>
                                        </div>
                                        <input type="text" class="form-control float-right" name="DeliveryDate" id="delivery_date" value="<?= $delivery_date; ?>">
                                    </div>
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
                                            <a href="order_summary.php"><button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
    // Fetch filter values from GET request
    $variety_id = isset($_GET['variety_id']) ? $_GET['variety_id'] : '';
    $delivery_date = isset($_GET['DeliveryDate']) ? $_GET['DeliveryDate'] : '';

    // Prepare the base SQL query to fetch orders and their sowing quantities from lot_sg
  $sql = "SELECT o.order_id, o.customer_name, im.item_name, im.item_code, o.delivery_date, oi.quantity, ls.total_production
                    FROM orders o
                    JOIN order_items oi ON o.order_id = oi.order_id
                    JOIN items_master im ON oi.item_id = im.item_id
                    JOIN lot_sg ls ON oi.item_name = ls.item_name AND o.delivery_date = ls.delivery_date
                    WHERE o.delivery_date = '$delivery_date'";

    // Add variety filter if variety_id is provided
    if (!empty($variety_id)) {
        $sql .= " AND im.item_name = '$variety_id'";
    }

    $sql .= " ORDER BY o.order_id"; // Optional: You can add ordering if needed

    // Execute the query
    $result = $conn->query($sql);

    // SQL query to fetch the summary by variety name, order quantity, buffer order quantity, and total production
    $summarySql = "SELECT im.item_name, im.item_code,
                SUM(CASE WHEN o.customer_name != 'Buffer Order' THEN oi.quantity ELSE 0 END) AS order_quantity,
                SUM(CASE WHEN o.customer_name = 'Buffer Order' THEN oi.quantity ELSE 0 END) AS buffer_order_quantity,
                ls.total_production AS total_production_quantity
                FROM orders o
                JOIN order_items oi ON o.order_id = oi.order_id
                JOIN items_master im ON oi.item_id = im.item_id
                JOIN lot_sg ls ON oi.item_name = ls.item_name AND o.delivery_date = ls.delivery_date
                WHERE o.delivery_date = '$delivery_date'";

    // Add variety filter if variety_id is provided
    if (!empty($variety_id)) {
        $summarySql .= " AND im.item_name = '$variety_id'";
    }

    $summarySql .= " GROUP BY im.item_name";

    // Execute the summary query
    $summaryResult = $conn->query($summarySql);
    ?>


    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <!-- Summary Table -->
                    <div class="card">

                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Filtered Orders Card for lot_gcs -->
                                    <!-- Shifted Summary Started  -->
                                    <div class="col-md-12 mb-3">
                                        <div class="d-flex justify-content-center align-items-center">
                                            <div class="d-flex align-items-center">
                                                <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->

                                            </div>
                                        </div>
                                        <div class="text-center">
                                            <h3 style="margin: 0;">
                                                <b>Available Stock forecast Summary</b>
                                            </h3>
                                            <h6 style="margin: 0;">
                                                <?php
                                                // Assuming $delivery_date is in the format 'YYYY-MM-DD - YYYY-MM-DD'
                                                $dates = explode(' - ', $delivery_date); // Split the string into two dates

                                                if (count($dates) === 2) {
                                                    $start_date = date("d M Y", strtotime($dates[0]));
                                                    $end_date = date("d M Y", strtotime($dates[1]));
                                                    echo "$start_date - $end_date";
                                                } else {
                                                    echo "";
                                                }
                                                ?>
                                            </h6>


                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <?php
                        // Initialize variables to hold the totals
                        $total_order_qty = 0;
                        $total_buffer_order_qty = 0;
                        $total_sowing_qty = 0;

                        // Calculate totals for order quantity, buffer order quantity, and sowing quantity
                        while ($summaryRow = $summaryResult->fetch_assoc()) {
                            $total_order_qty += $summaryRow['order_quantity'];
                            $total_buffer_order_qty += $summaryRow['buffer_order_quantity'];
                            $total_sowing_qty += $summaryRow['total_production_quantity'];
                        }

                        // Reset the result pointer to use in the table again
                        $summaryResult->data_seek(0);
                        $extra_qty = $total_order_qty * 0.15; // Calculate 15% of the total order quantity
                        $display_qty = $total_order_qty + $extra_qty; // Add 15% to the total order quantity
                        ?>

                        <div class="card-body">
                            <table class="table table-sm summary" id="example1">
                                <!-- New row for displaying totals above the table header -->
                                <thead>
                                    <tr>
                                        <th>SR No</th>
                                        <th>Variety Name</th>
                                        <th>Lot Number</th>
                                        <th>Total Sowing Quantity</th>
                                        <th>Order Quantity</th>
                                        <th>Buffer Order Quantity</th>
                                        <!-- <th>Balance</th> -->
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr_no = 1; // Initialize serial number
                                    while ($summaryRow = $summaryResult->fetch_assoc()) {
                                        $order_quantity = $summaryRow['order_quantity'];
                                        $buffer_order_quantity = $summaryRow['buffer_order_quantity'];
                                        $total_production_quantity = $summaryRow['total_production_quantity'];
                                        $item_code = $summaryRow['item_code'];
                                        $sum_of_order_and_buffer_qty = $order_quantity + $buffer_order_quantity;
                                        // $balance = $total_production_quantity - $sum_of_order_and_buffer_qty;
                                    ?>
                                        <tr>
                                            <td><?php echo $sr_no++; ?></td>
                                            <td><?php echo $summaryRow['item_name']; ?></td>
                                            <td><?php echo $item_code; ?></td>
                                            <td><?php echo $total_production_quantity; ?></td>
                                            <td><?php echo $order_quantity; ?></td>
                                            <td><?php echo $buffer_order_quantity; ?></td>
                                            <!-- <td><?php echo $balance; ?></td> -->
                                        </tr>
                                    <?php } ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td colspan="1" style="font-weight: bold;">Total </td>
                                        <td style="font-weight: bold;"><?php echo $total_sowing_qty; ?></td>
                                        <td style="font-weight: bold;"><?php echo $total_order_qty; ?></td>
                                        <td style="font-weight: bold;"><?php echo $total_buffer_order_qty; ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                        </div>



                    </div>

                    <!-- Orders Table -->
                    <div class="card">
                        <div class="card-header">
                            <div class="row">
                                <div class="col-md-12">
                                    <!-- Filtered Orders Card for lot_gcs -->
                                    <!-- Shifted Summary Started  -->
                                    <div class="col-md-12 mb-3">
                                        <!-- <div class="d-flex justify-content-center align-items-center">
                                            <div class="d-flex align-items-center">
                                                <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;">
                                            </div>
                                        </div> -->
                                        <div class="text-center">
                                            <h3 style="margin: 0;">
                                                <b>Available Stock forecast Details</b>
                                            </h3>
                                            <h6 style="margin: 0;">
                                                <?php
                                                // Assuming $delivery_date is in the format 'YYYY-MM-DD - YYYY-MM-DD'
                                                $dates = explode(' - ', $delivery_date); // Split the string into two dates

                                                if (count($dates) === 2) {
                                                    $start_date = date("d M Y", strtotime($dates[0]));
                                                    $end_date = date("d M Y", strtotime($dates[1]));
                                                    echo "$start_date - $end_date";
                                                } else {
                                                    echo "";
                                                }
                                                ?>
                                            </h6>

                                            <!-- <div class="col-md-3">
                                                        <div class="text-center">
                                                       
                                                        </div>
                                                   </div> -->
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card-body table-responsive ">
                            <table id="OrdersTableReport" class="table">
                                <thead>
                                    <tr>
                                        <th>SR No</th>
                                        <th>Order Id</th>
                                        <th>Client Name</th>
                                        <th>Variety Name</th>
                                        <th>Lot Number</th>
                                        <th>Order Quantity</th>
                                        <th>Delivery Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        $sr_no = 1;
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . $sr_no++ . "</td>";
                                            echo "<td>" . 'ARV' . $row['order_id'] . "</td>";

                                            // Check if customer_name is "Buffer Order" and apply a background color
                                            if ($row['customer_name'] == 'Buffer Order') {
                                                echo "<td class=''><span class='bg-primary text-white'>" . $row['customer_name'] . "</span></td>";
                                            } else {
                                                echo "<td>" . $row['customer_name'] . "</td>";
                                            }

                                            echo "<td>" . $row['item_name'] . "</td>";
                                            echo "<td>" . $row['item_code'] . "</td>";
                                            echo "<td>" . $row['quantity'] . "</td>";
                                            echo "<td>" . $row['delivery_date'] . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='7' style='text-align: center'>No records found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</div>


<?php require('includes/footer.php'); ?>
<script>
    $(document).ready(function() {
        $('#delivery_date').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });

    });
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
                    .column(4, {
                        page: 'current'
                    }) // Assuming the Quantity column is the 5th column (index 4)
                    .data()
                    .reduce(function(a, b) {
                        return intVal(a) + intVal(b);
                    }, 0);


                // Update the total quantity at the top of the thead
                $('#totalTraysTopValue').html(totalTrays ? totalTrays : 0);

            }
        });

        // Trigger footerCallback on initial load
        table.draw();
    });
    //     $(document).ready(function() {
    //     var table = $('#OrdersTableReportSummary').DataTable({
    //         "paging": true,
    //         "lengthChange": true,
    //         "searching": true,
    //         "ordering": true,
    //         "info": true,
    //         "autoWidth": false,
    //         "responsive": false,
    //         "order": [
    //             [0, "desc"]
    //         ],
    //         "pageLength": 100,
    //         "footerCallback": function(row, data, start, end, display) {
    //             var api = this.api();

    //             // Function to remove formatting and return integer data
    //             var intVal = function(i) {
    //                 return typeof i === 'string' ?
    //                     i.replace(/[\$,]/g, '') * 1 :
    //                     typeof i === 'number' ?
    //                     i : 0;
    //             };

    //             // Calculate total Order Quantity for the current page
    //             var totalOrderQty = api
    //                 .column(2, { page: 'current' }) // 3rd column (Order Quantity)
    //                 .data()
    //                 .reduce(function(a, b) {
    //                     return intVal(a) + intVal(b);
    //                 }, 0);

    //             // Calculate total Buffer Order Quantity for the current page
    //             var totalBufferOrderQty = api
    //                 .column(3, { page: 'current' }) // 4th column (Buffer Order Quantity)
    //                 .data()
    //                 .reduce(function(a, b) {
    //                     return intVal(a) + intVal(b);
    //                 }, 0);

    //             // Calculate total Sowing Quantity for the current page
    //             var totalSowingQty = api
    //                 .column(4, { page: 'current' }) // 5th column (Total Sowing Quantity)
    //                 .data()
    //                 .reduce(function(a, b) {
    //                     return intVal(a) + intVal(b);
    //                 }, 0);

    //             // Update the totals in the top row of the table header
    //             $('#OrdersTableReportSummary thead tr:eq(0) td:eq(2)').html(totalOrderQty);
    //             $('#OrdersTableReportSummary thead tr:eq(0) td:eq(3)').html(totalBufferOrderQty);
    //             $('#OrdersTableReportSummary thead tr:eq(0) td:eq(4)').html(totalSowingQty);
    //             $('#OrdersTableReportSummary thead tr:eq(0) td:eq(5)').html(totalSowingQty - (totalOrderQty + totalBufferOrderQty));
    //         }
    //     });

    //     // Trigger footerCallback on initial load
    //     table.draw();
    // });
</script>
<script>
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });
</script>