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

        .table th,
        .table td {
            /* border: 1px solid #000; */
            padding: 8px;
            text-align: left;
        }

        .table thead {
            background-color: #f2f2f2;
        }
    }
    
    /* Define the blinking effect */
    @keyframes blink {
        0% { opacity: 1; }
        50% { opacity: 0; }
        100% { opacity: 1; }
    }

    /* Apply the blinking effect to the urgent quantity */
    .urgent-quantity {
        animation: blink 2s infinite; /* Blinking animation */
        text-align: center;
        padding : 7px;
        font-weight: bolder;
        font-size: large;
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

                                    // Format the delivery date for display
                                    if (strpos($delivery_date, ' - ') !== false) {
                                        // Split the date range into start and end dates
                                        $dates = explode(' - ', $delivery_date);

                                        // Convert both dates to the desired format (d-m-Y)
                                        $start_date = date('d-m-Y', strtotime($dates[0]));
                                        $end_date = date('d-m-Y', strtotime($dates[1]));

                                        // Combine the dates back into a range with the desired format
                                        $delivery_date = "$start_date - $end_date";
                                    } else {
                                        // If it's a single date, format it to 'd-m-Y'
                                        $delivery_date = date('d-m-Y', strtotime($delivery_date));
                                    }
 
                                    ?>

        <div class="col-md-2">
            <label for="delivery_date">Delivery Date</label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="far fa-calendar-alt"></i>
                    </span>
                </div>
                <input type="text" class="form-control float-right" name="DeliveryDate" id="delivery_date" value="<?= isset($_GET['DeliveryDate']) ? $_GET['DeliveryDate'] : date('Y-m-d') ?>">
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




                        <div class="card-body">
                        <table class="table table-sm" id="example1">
    <thead>
        <tr>
            <th>Id</th>
            <th>Variety Name</th>
            <th>Buffer Qty</th>
            <th>Delivery Date</th>
        </tr>
    </thead>
    <tbody>
    <?php
    // Check if the DeliveryDate is set in the GET request
    if (isset($_GET['DeliveryDate'])) {
        // Get the DeliveryDate and format it for the SQL query
        $deliveryDate = $_GET['DeliveryDate'];
        
        // Create the delivery date string
        $delivery_date_sql = str_replace('/', '-', $deliveryDate); // Replace slashes if any
        $delivery_date_sql = date('d-m-Y', strtotime($delivery_date_sql)); // Convert to d-m-Y format
        
        // If the DeliveryDate contains a range
        if (strpos($deliveryDate, ' - ') !== false) {
            $dates = explode(' - ', $deliveryDate);
            $start_date = date('d-m-Y', strtotime(str_replace('/', '-', $dates[0])));
            $end_date = date('d-m-Y', strtotime(str_replace('/', '-', $dates[1])));
            // Create the delivery date string
            $delivery_date_sql = $start_date . ' - ' . $end_date;
        } else {
            // If it's a single date
            $delivery_date_sql = date('d-m-Y', strtotime(str_replace('/', '-', $deliveryDate)));
        }

        // Build the SQL query based on the delivery date and (optional) variety name
        $sql = "SELECT o.order_id, oi.item_name, oi.quantity, o.delivery_date 
                     FROM orders o 
                     LEFT JOIN order_items oi ON o.order_id = oi.order_id 
                     WHERE o.customer_name = 'Buffer Order' 
                     AND o.delivery_date = '$delivery_date_sql' 
                    AND o.order_status NOT IN ('New Order', 'Cancelled')";

        // Check if a variety is selected
        if (!empty($_GET['variety_id'])) {
            $variety_id = $conn->real_escape_string($_GET['variety_id']);  // Prevent SQL injection
            $sql .= " AND oi.item_name = '$variety_id'";
        }

        // Execute the query
        $result = $conn->query($sql);
       
        // Display the fetched data in the table
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Format the delivery date
                $delivery_dates = $row['delivery_date'];
                $dates = explode(' - ', $delivery_dates);
                
                if (count($dates) == 2) {
                    // Create DateTime objects for both start and end dates
                    $start_date = DateTime::createFromFormat('d-m-Y', $dates[0]);
                    $end_date = DateTime::createFromFormat('d-m-Y', $dates[1]);
                    
                    // Format the dates as "d-M-Y" (e.g., 11-Oct-2024)
                    $formatted_start_date = $start_date->format('d-M-Y');
                    $formatted_end_date = $end_date->format('d-M-Y');
                    $delivery_date_to_display = $formatted_start_date .' - '.$formatted_end_date;
                } else {
                    // If the format is not as expected, output the original date
                    $delivery_date_to_display = $row['delivery_date'];
                }
                
                echo "<tr>
                        <td>{$row['order_id']}</td>
                        <td>{$row['item_name']}</td>
                        <!-- <td><span class='urgent-quantity badge badge-primary'>{$row['quantity']}</span></td> -->
                        <td>{$row['quantity']}</td>
                        <td>{$delivery_date_to_display}</td>
                    </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No records found.</td></tr>";
        }
    }
    ?>
</tbody>

</table>

                        </div>



                    </div>

                    <!-- Orders Table -->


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