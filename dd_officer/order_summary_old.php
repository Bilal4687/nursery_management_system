<?php

$current_page = "Order Summary";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');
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
                    <h1 class="m-0">Order Summary</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Order Summary</li>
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
                                                ORDER BY im.item_name";

                                        $result_for_item_names = $conn->query($sql_for_item_names);

                                        if ($result_for_item_names->num_rows > 0) {
                                            echo '<option value="">Select Variety Name</option>';
                                            while ($row_for_item_names = $result_for_item_names->fetch_assoc()) {
                                                // Check if this item_id matches the selected variety_id from the URL
                                                $selected = (isset($_GET['variety_id']) && $_GET['variety_id'] == $row_for_item_names['item_id']) ? 'selected' : '';
                                                echo '<option value="' . $row_for_item_names['item_id'] . '" ' . $selected . '>' . $row_for_item_names['item_name'] . '</option>';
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
    <!-- PHP Code -->
    <?php
    // Fetch filter values from GET request
    $variety_id = isset($_GET['variety_id']) ? $_GET['variety_id'] : '';
    $delivery_date = isset($_GET['DeliveryDate']) ? $_GET['DeliveryDate'] : '';

    // Prepare the base SQL query
    $sql = "SELECT o.order_id, o.customer_name, im.item_name, o.delivery_date, oi.quantity
    FROM orders o
    JOIN order_items oi ON o.order_id = oi.order_id
    JOIN items_master im ON oi.item_id = im.item_id
    WHERE o.delivery_date = '$delivery_date'";

    // Add variety filter if variety_id is provided
    if (!empty($variety_id)) {
        $sql .= " AND im.item_id = '$variety_id'";
    }

    $sql .= " ORDER BY o.order_id"; // Optional: You can add ordering if needed

    // Execute the query
    $result = $conn->query($sql);

    // SQL query to fetch the summary by variety name
    $summarySql = "SELECT im.item_name, SUM(oi.quantity) as total_quantity
        FROM orders o
        JOIN order_items oi ON o.order_id = oi.order_id
        JOIN items_master im ON oi.item_id = im.item_id
        WHERE o.delivery_date = '$delivery_date'";

    // Add variety filter if variety_id is provided
    if (!empty($variety_id)) {
        $summarySql .= " AND im.item_id = '$variety_id'";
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
                            <?php if ($summaryResult->num_rows > 0) { ?>
                                <table class="table table-sm summary" id="example1" style="margin: 0 auto; text-align: center;">
                                    <thead>
                                        <tr>
                                            <th>Variety Name</th>
                                            <th>Total Quantity</th>
                                            <th>Sowing Total Quantity</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while ($summaryRow = $summaryResult->fetch_assoc()) { ?>
                                            <tr>
                                                <td><?php echo $summaryRow['item_name']; ?></td>
                                                <td><?php echo $summaryRow['total_quantity']; ?></td>
                                                <td>
                                                    <?php
                                                    $sowing_quantity_for_total = floor($summaryRow['total_quantity'] + ($summaryRow['total_quantity'] * 0.15));
                                                    echo $sowing_quantity_for_total;
                                                    ?>
                                                </td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>


                                </table>
                            <?php } else { ?>
                                <p style="text-align: center;">No summary data available.</p>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="card">
                        <!-- Existing Table -->
                        <div class="card-body table-responsive">
                            <table id="OrdersTableReport" class="table">
                                <thead>
                                    <?php

                                    if (isset($_GET['DeliveryDate']) && !empty($_GET['DeliveryDate'])) {
                                    ?>
                                        <tr>
                                            <th></th>
                                            <th></th>
                                            <th></th>
                                            <th>Total Quantity:</th>
                                            <th style="text-align: left;" id="totalTraysTopValue"></th>
                                            <th></th>
                                            <th></th>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                    <tr>
                                        <th>SR No</th>
                                        <th>Order Id</th>
                                        <th>Client Name</th>
                                        <th>Variety Name</th>
                                        <th>Order Quantity</th>
                                        <th>Sowing Quantity</th>
                                        <!-- <th>Balance Quantity</th> -->
                                        <th>Delivery Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if ($result->num_rows > 0) {
                                        $sr_no = 1;
                                        while ($row = $result->fetch_assoc()) {
                                            $sowing_quantity = $row['quantity'] + ($row['quantity'] * 0.15);
                                            echo "<tr>";
                                            echo "<td>" . $sr_no++ . "</td>";
                                            echo "<td>" . 'ARV' . $row['order_id'] . "</td>";
                                            echo "<td>" . $row['customer_name'] . "</td>";
                                            echo "<td>" . $row['item_name'] . "</td>";
                                            echo "<td>" . $row['quantity'] . "</td>";
                                            echo "<td>" . floor($sowing_quantity) . "</td>";
                                            // echo "<td>" . $sowing_quantity - $row['quantity'] . "</td>";
                                            echo "<td>" . $row['delivery_date'] . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td class='' colspan='6' style='text-align: center'>No records found</td></tr>";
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
</script>
<script>
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });
</script>