<?php
$current_page = "Master Report";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
?>
<style>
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

<style>
    /* Custom styles */
    /* .badge {
        font-size: 0.9em;
        padding: 5px 10px;
        border-radius: 0.5rem;
    } */
    .table-striped tbody tr:nth-of-type(odd) {
        background-color: #f9f9f9;
    }

    .table-striped tbody tr:hover {
        background-color: #e9ecef;
    }
</style>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Master Report</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Master Report</li>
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
                                    <!-- <div class="col-md-3">
                                        <label for="order_status">Order Status</label>
                                        <select name="order_status" id="order_status" class="custom-select">
                                            <option selected disabled value="Select">Select</option>
                                            <option value="All" <?= (!isset($_GET['order_status']) || $_GET['order_status'] == 'All') ? 'selected' : '' ?>>All</option>
                                            <option value="New Order" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'New Order') ? 'selected' : '' ?>>New Order</option> -->
                                    <!-- <option value="Processing-S&G" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Processing-S&G') ? 'selected' : '' ?>>Processing-S&G</option>
                                                <option value="Processing-G&C" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Processing-G&C') ? 'selected' : '' ?>>Processing-G&C</option>
                                                <option value="Dispatched" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Dispatched') ? 'selected' : '' ?>>Dispatched</option>
                                                <option value="Delivered" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Delivered') ? 'selected' : '' ?>>Delivered</option>
                                                <option value="Billed" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Billed') ? 'selected' : '' ?>>Billed</option>
                                                <option value="Completed" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Completed') ? 'selected' : '' ?>>Completed</option> -->
                                    <!-- <option value="Cancelled" <?= (isset($_GET['order_status']) && $_GET['order_status'] == 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                    </div> -->

                                    <div class="col-md-3 d-flex align-items-end">
                                        <div class="row w-100">
                                            <div class="col-md-4">
                                                <button type="submit" class="btn btn-secondary btn-sm" style="width: 100%;">Apply Filter</button>
                                            </div>
                                            <div class="col-md-4">
                                                <button type="button" id="clearButton" class="btn btn-danger btn-sm" style="width: 100%;">Clear</button>
                                            </div>
                                            <!-- <div class="col-md-4">
                                                <button id="printButton" class="btn btn-primary btn-sm" style="width: 100%; background-color: #17a2b8 !important;">Print Report</button>
                                            </div> -->
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <!-- Filtered Orders Card -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-center align-items-center">
                                        <div class="d-flex align-items-center">
                                            <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                            <div class="text-center">
                                                <h3 style="margin: 0;">
                                                    <b>Master Report</b>
                                                </h3>
                                                <h6 style="margin: 0;">
                                                    <?php
                                                    if (!empty($_GET['from_date']) && !empty($_GET['to_date'])) {
                                                        // Display both dates with "from" and "to"
                                                        echo '(from ' . date('d-M-Y', strtotime($_GET['from_date'])) . ' to ' . date('d-M-Y', strtotime($_GET['to_date'])) . ')';
                                                    } elseif (!empty($_GET['from_date'])) {
                                                        // Display only the from_date
                                                        echo '(' . date('d-M-Y', strtotime($_GET['from_date'])) . ')';
                                                    } elseif (!empty($_GET['to_date'])) {
                                                        // Display only the to_date
                                                        echo '(' . date('d-M-Y', strtotime($_GET['to_date'])) . ')';
                                                    } elseif (isset($_GET['order_status']) && !empty($_GET['order_status']) && $_GET['order_status'] != 'All') {
                                                        // Display only the order status if it's not "All"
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

                    <?php
                    $where_conditions = [];

                    if (!empty($_GET['from_date'])) {
                        $from_date = $_GET['from_date'];
                        $where_conditions[] = "o.updated_at >= '$from_date 00:00:00'";
                    }
                    if (!empty($_GET['to_date'])) {
                        $to_date = $_GET['to_date'];
                        $where_conditions[] = "o.updated_at <= '$to_date 23:59:59'";
                    }
                    $where_conditions[] = "o.customer_name != 'Buffer Order'";
                    $where_conditions[] = "o.order_status NOT IN ('Cancelled', 'Completed')";


                    $where_sql = count($where_conditions) ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

                    // SQL query to group by variety and get status-wise counts
                    $sql = "SELECT 
                                im.item_name AS variety,
                                SUM(CASE WHEN o.order_status = 'New Order' THEN 1 ELSE 0 END) AS new_order,
                                SUM(CASE WHEN o.order_status = 'Processing-S&G' THEN 1 ELSE 0 END) AS processing_sg,
                                SUM(CASE WHEN o.order_status = 'Processing-G&C' THEN 1 ELSE 0 END) AS processing_gc,
                                SUM(CASE WHEN o.order_status = 'Dispatched' THEN 1 ELSE 0 END) AS dispatch,
                                SUM(CASE WHEN o.order_status = 'Delivered' THEN 1 ELSE 0 END) AS delivered,
                                COUNT(DISTINCT o.order_id) AS total_orders,
                                SUM(oi.quantity) AS total_quantity
                            FROM orders o
                            JOIN order_items oi ON o.order_id = oi.order_id
                            JOIN items_master im ON oi.item_id = im.item_id
                            $where_sql
                            GROUP BY im.item_name
                            ORDER BY im.item_name ASC
                        ";

                    $result = $conn->query($sql);
                    ?>

                      <div class="row">
                        <div class="col-md-12">
                            <div class="card mb-3">
                                <div class="card-body">
                                    <h3 style="text-align: center;"><b>Complete Order Summary List</b></h3>
                                    <div class="table-responsive">


                                        <table class="table table-striped table-bordered table-sm nowrap" style="margin: 0 auto; text-align: center;" id="OrderSummary">

                                            <thead>
                                                <tr>
                                                    <th colspan="8"><?= date('j-M-Y', strtotime($_GET['from_date'])) . " to " . date('j-M-Y', strtotime($_GET['to_date'])) ?></th>
                                                </tr>
                                                <tr>
                                                    <th>Variety</th>
                                                    <th>New Order</th>
                                                    <th>Processing S&G</th>
                                                    <th>Processing G&C</th>
                                                    <th>Dispatch</th>
                                                    <th>Delivered</th>
                                                    <th>Total</th>
                                                    <th>Total Plant Qty</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                if ($result && $result->num_rows > 0) {
                                                    while ($row = $result->fetch_assoc()) {
                                                        echo "<tr>
                                                                <td>{$row['variety']}</td>
                                                                <td>{$row['new_order']}</td>
                                                                <td>{$row['processing_sg']}</td>
                                                                <td>{$row['processing_gc']}</td>
                                                                <td>{$row['dispatch']}</td>
                                                                <td>{$row['delivered']}</td>
                                                                <td>{$row['total_orders']}</td>
                                                                <td>{$row['total_quantity']}</td>
                                                            </tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='8'>No data found for selected dates</td></tr>";
                                                }
                                                ?>
                                            </tbody>

                                            <tfoot>
                                                <tr>
                                                    <th>Total</th>
                                                    <th id="NewOrderCount"></th>
                                                    <th id="ProcessingSGCount"></th>
                                                    <th id="ProcessingGCCount"></th>
                                                    <th id="DispatchedCount"></th>
                                                    <th id="DeliveredCount"></th>
                                                    <th id="TotalCount"></th>
                                                    <th id="quantityTotalForOrderSummary"></th>
                                                    <th`>
                                                        </th>
                                                </tr>
                                            </tfoot>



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
                                    <h3 style="text-align: center;"><b>Complete Order List</b></h3>
                                    <div class="table-responsive">


                                        <table class="table table-striped table-bordered table-sm nowrap" style="margin: 0 auto; text-align: center;" id="MasterTable">
                                            <thead>
                                                <tr>
                                                    <th>Sr no</th>
                                                    <th>Order ID</th>
                                                    <th>Order Date</th>
                                                    <th>Customer Name</th>
                                                    <th>Variety Name</th>
                                                    <th>Delivery Date</th>
                                                    <th>Order Status</th>
                                                    <th>Transport Mode</th>
                                                    <th>Rate</th>
                                                    <th>Quantity</th>
                                                    <th>Total Amount</th>
                                                    <th>Advance</th>
                                                    <th>Balance</th>
                                                    <th>Order Taken</th>
                                                </tr>
                                            </thead>
                                            <?php
                                            // Check if from_date or to_date is set and not empty
                                            if (isset($_GET['from_date']) && !empty($_GET['from_date']) || isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                            ?>
                                                <tbody>
                                                    <?php
                                                    $where_conditions = [];

                                                    // Check for 'from_date' filter
                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                        $from_date = $_GET['from_date'];
                                                        if (!isset($_GET['to_date']) || empty($_GET['to_date'])) {
                                                            // If no 'to_date' is provided, filter for the exact 'from_date'
                                                            $where_conditions[] = "o.updated_at >= '$from_date 00:00:00'"; // Start of the day
                                                            $where_conditions[] = "o.updated_at < DATE_ADD('$from_date', INTERVAL 1 DAY)"; // Until the end of the day
                                                        } else {
                                                            // If 'to_date' is provided, filter for range
                                                            $where_conditions[] = "o.updated_at >= '$from_date 00:00:00'"; // Start of the day
                                                        }
                                                    }

                                                    // Check for 'to_date' filter
                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                        $to_date = $_GET['to_date'];
                                                        if (!isset($_GET['from_date']) || empty($_GET['from_date'])) {
                                                            // If no 'from_date' is provided, filter for the exact 'to_date'
                                                            $where_conditions[] = "o.updated_at < DATE_ADD('$to_date', INTERVAL 1 DAY)"; // Until the end of the day
                                                        } else {
                                                            // If 'from_date' is provided, filter for range
                                                            $where_conditions[] = "o.updated_at <= '$to_date 23:59:59'"; // End of the day
                                                        }
                                                    }

                                                    // Add condition to exclude orders with customer name "Buffer Order"
                                                    $where_conditions[] = "o.customer_name != 'Buffer Order'";

                                                    // Build WHERE SQL clause
                                                    $where_sql = count($where_conditions) > 0 ? 'WHERE ' . implode(' AND ', $where_conditions) : '';

                                                    // SQL query to retrieve orders
                                                    $sql = "SELECT o.*, oi.quantity, im.item_name, ic.category_name, oi.Price, u.username
                                                                FROM orders o 
                                                                INNER JOIN order_items oi ON o.order_id = oi.order_id
                                                                INNER JOIN items_master im ON oi.item_id = im.item_id
                                                                INNER JOIN items_categories ic ON im.category_id = ic.category_id
                                                                INNER JOIN users u ON o.order_taken_by = u.user_id
                                                                $where_sql";

                                                    $result = $conn->query($sql);

                                                    // Check if results exist
                                                    if ($result->num_rows > 0) {
                                                        $sr_no = 1;
                                                        while ($row = $result->fetch_assoc()) {
                                                            // Format dates as needed
                                                            $formatted_order_date = date('d-M-Y', strtotime($row['updated_at']));
                                                            $row['updated_at'] = $formatted_order_date; // Change order_date to updated_at in display

                                                            $delivery_date_range = $row['delivery_date'];
                                                            $delivery_dates = explode(" - ", $delivery_date_range);
                                                            $formatted_delivery_dates = [];
                                                            foreach ($delivery_dates as $date) {
                                                                $formatted_delivery_dates[] = date('d-M-Y', strtotime($date));
                                                            }
                                                            $formatted_delivery_date_range = implode(" - ", $formatted_delivery_dates);
                                                            $row['delivery_date'] = $formatted_delivery_date_range;

                                                            $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                                            $row['sowing_date'] = $formatted_sowing_date;
                                                    ?>

                                                            <tr>
                                                                <td><?= $sr_no ?></td>
                                                                <td><?= 'ARV' . $row['order_id'] ?></td>
                                                                <td><?= $row['updated_at'] ?></td> <!-- Changed from order_date to updated_at -->
                                                                <td><?= $row['customer_name'] ?></td>
                                                                <td><?= $row['item_name'] ?></td>
                                                                <td><?= $row['delivery_date'] ?></td>

                                                                <td>
                                                                    <?php
                                                                    $status = $row['order_status'];
                                                                    $badge_style = '';

                                                                    switch ($status) {
                                                                        case 'New Order':
                                                                            $badge_style = 'background-color: #007bff; color: white;'; // New Order
                                                                            break;
                                                                        case 'Processing-S&G':
                                                                            $badge_style = 'background-color: #f6de4b; color: black;'; // Processing
                                                                            break;
                                                                        case 'Processing-G&C':
                                                                            $badge_style = 'background-color: #ffa213; color: black;'; // Processing
                                                                            break;
                                                                        case 'Dispatched':
                                                                            $badge_style = 'background-color: #97E7E5; color: black;'; // Dispatched
                                                                            break;
                                                                        case 'Delivered':
                                                                            $badge_style = 'background-color: #009DD1; color: white;'; // Delivered
                                                                            break;
                                                                        case 'Completed':
                                                                            $badge_style = 'background-color: #7ED348; color: white;'; // Completed
                                                                            break;
                                                                        case 'Cancelled':
                                                                            $badge_style = 'background-color: #dc3545; color: white;'; // Cancelled
                                                                            break;
                                                                        default:
                                                                            $badge_style = 'background-color: #f8f9fa; color: black;'; // Default style
                                                                            break;
                                                                    }
                                                                    ?>
                                                                    <span class="badge" style="<?= $badge_style ?>"><?= $status ?></span>
                                                                    <!-- <span class="badge" style="<?= $badge_style ?>"><?= $status === 'Processing-G&C' || $status === 'Processing-S&G' ? 'Inprogress' : $status ?></span> -->
                                                                </td>

                                                                <td><?= $row['delivery_mode'] ?></td>
                                                                <td><?= $row['Price'] ?></td>
                                                                <td><?= $row['quantity'] ?></td>
                                                                <td><?= $row['total_amount'] ?></td>
                                                                <td><?= $row['advance_payment'] ?></td>
                                                                <td><?= $row['balance'] ?></td>
                                                                <td><?= $row['username'] ?></td>
                                                            </tr>
                                                    <?php
                                                            $sr_no++;
                                                        }
                                                    } else {
                                                        echo "<tr><td colspan='8'>No data found</td></tr>";
                                                    }
                                                    ?>
                                                </tbody>

                                                <tfoot>
                                                    <tr>
                                                        <th colspan="8">Total</th>
                                                        <th id="quantityTotal"></th>
                                                        <th id="priceTotal"></th>
                                                        <th id="advanceTotal"></th>
                                                        <th id="balanceTotal"></th>
                                                        <th colspan="1"></th>
                                                        <th`>
                                                            </th>
                                                    </tr>
                                                </tfoot>

                                            <?php
                                            } else {
                                                echo "<p>Please apply filters to see the data.</p>";
                                            }
                                            ?>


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
    $(document).ready(function() {

        $('#MasterTable_wrapper').find('.col-md-6:eq(0)').append(`
            <div class="mt-2 mb-2" role="group" aria-label="Basic example">
            <button type="button" id="filterNewOrder" value="New Order" class="btn btn-sm" style="background-color: #007bff; color: white;">New Order</button>
            <button type="button" id="filterSG" value="Processing-S&G" class="btn btn-sm" style="background-color: #f6de4b; color: black;">Processing-S&G</button>
            <button type="button" id="filterGC" value="Processing-G&C" class="btn btn-sm" style="background-color: #ffa213; color: black;">Processing-G&C</button>
            <button type="button" id="filterDispatched" value="Dispatched" class="btn btn-sm" style="background-color: #97E7E5; color: black;">Dispatched</button>
            <button type="button" id="filterDelivered" value="Delivered" class="btn btn-sm" style="background-color: #009DD1; color: white;">Delivered</button>
            <button type="button" id="filterCompleted" value="Completed" class="btn btn-sm" style="background-color: #7ED348; color: white;">Completed</button>
            <button type="button" id="filterCancelled" value="Cancelled" class="btn btn-sm" style="background-color: #dc3545; color: white;">Cancelled</button>
            <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
            </div>
            `);
    });

    var fromDate = "<?php echo isset($_GET['from_date']) ? $_GET['from_date'] : ''; ?>";
    var toDate = "<?php echo isset($_GET['to_date']) ? $_GET['to_date'] : ''; ?>";

    // <button type="button" id="filterOrderClosed" value="Order Closed" class="btn btn-sm btn-light">Order Closed</button>

    $("#OrderSummary").DataTable({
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
                title: 'Order Summary Report',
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
                    // Get the DataTable API
                    var api = $('#OrderSummary').DataTable();

                    // Manually set footer values into print view
  
                  
                   var NewOrderCount = api
                        .column(1, {
                            search: 'applied'
                        })
                        .data()
                        .reduce((a, b) => {
                            let val = typeof b === 'string' ? b.replace(/[\$,]/g, '') * 1 : b;
                            return a + val;
                        }, 0);

                     var ProcessingSGCount = api
                        .column(2, {
                            search: 'applied'
                        })
                        .data()
                        .reduce((a, b) => {
                            let val = typeof b === 'string' ? b.replace(/[\$,]/g, '') * 1 : b;
                            return a + val;
                        }, 0);
                  
                  
                     var ProcessingGCCount = api
                        .column(3, {
                            search: 'applied'
                        })
                        .data()
                        .reduce((a, b) => {
                            let val = typeof b === 'string' ? b.replace(/[\$,]/g, '') * 1 : b;
                            return a + val;
                        }, 0);
                  
                   var DispatchedCount = api
                        .column(4, {
                            search: 'applied'
                        })
                        .data()
                        .reduce((a, b) => {
                            let val = typeof b === 'string' ? b.replace(/[\$,]/g, '') * 1 : b;
                            return a + val;
                        }, 0);
                  
                   var DeliveredCount = api
                        .column(5, {
                            search: 'applied'
                        })
                        .data()
                        .reduce((a, b) => {
                            let val = typeof b === 'string' ? b.replace(/[\$,]/g, '') * 1 : b;
                            return a + val;
                        }, 0);
                  
                   var TotalCount = api
                        .column(6, {
                            search: 'applied'
                        })
                        .data()
                        .reduce((a, b) => {
                            let val = typeof b === 'string' ? b.replace(/[\$,]/g, '') * 1 : b;
                            return a + val;
                        }, 0);
                  
                                    var quantityTotalForOrderSummary = api
                        .column(7, {
                            search: 'applied'
                        })
                        .data()
                        .reduce((a, b) => {
                            let val = typeof b === 'string' ? b.replace(/[\$,]/g, '') * 1 : b;
                            return a + val;
                        }, 0);
                    // Inject footer total into print window
                  $(win.document.body).find('tfoot th').eq(1).html(NewOrderCount.toFixed(2));
                  $(win.document.body).find('tfoot th').eq(2).html(ProcessingSGCount.toFixed(2));
                  $(win.document.body).find('tfoot th').eq(3).html(ProcessingGCCount.toFixed(2));
                  $(win.document.body).find('tfoot th').eq(4).html(DispatchedCount.toFixed(2));
                  $(win.document.body).find('tfoot th').eq(5).html(DeliveredCount.toFixed(2));
                  $(win.document.body).find('tfoot th').eq(6).html(TotalCount.toFixed(2));
                  $(win.document.body).find('tfoot th').eq(7).html(quantityTotalForOrderSummary.toFixed(2));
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

            var NewOrderCount = api
                .column(1, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);

            var ProcessingSGCount = api
                .column(2, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);

            var ProcessingGCCount = api
                .column(3, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);
            var DispatchedCount = api
                .column(4, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);
            var DeliveredCount = api
                .column(5, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);
            var TotalCount = api
                .column(6, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);
            var quantityTotalForOrderSummary = api
                .column(7, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);




            // Update the footer with the calculated totals

            $(api.column(1).footer()).html(NewOrderCount.toFixed(2));
            $(api.column(2).footer()).html(ProcessingSGCount.toFixed(2));
            $(api.column(3).footer()).html(ProcessingGCCount.toFixed(2));
            $(api.column(4).footer()).html(DispatchedCount.toFixed(2));
            $(api.column(5).footer()).html(DeliveredCount.toFixed(2));
            $(api.column(6).footer()).html(TotalCount.toFixed(2));
            $(api.column(7).footer()).html(quantityTotalForOrderSummary.toFixed(2));

        }
    }).buttons().container().appendTo('#OrderSummary_wrapper .col-md-6:eq(0)');


    $("#MasterTable").DataTable({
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

            // Calculate totals for each relevant column
            var priceTotal = api
                .column(10, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);

            var quantityTotal = api
                .column(9, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);

            var advanceTotal = api
                .column(11, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);

            var balanceTotal = api
                .column(12, {
                    search: 'applied'
                })
                .data()
                .reduce((a, b) => intVal(a) + intVal(b), 0);

            // Update the footer with the calculated totals
            $(api.column(10).footer()).html(priceTotal.toFixed(2));
            $(api.column(9).footer()).html(quantityTotal.toFixed(2));
            $(api.column(11).footer()).html(advanceTotal.toFixed(2));
            $(api.column(12).footer()).html(balanceTotal.toFixed(2));
        }
    }).buttons().container().appendTo('#MasterTable_wrapper .col-md-6:eq(0)');




    $(document).ready(function() {
        var table = $('#MasterTable').DataTable();

        // Attach click events for each filter button
        $('#filterNewOrder').on('click', function() {
            var status = $(this).val();
            table.column(6).search(status).draw();
        });

        $('#filterSG').on('click', function() {
            var status = $(this).val();

            table.column(6).search(status).draw();
        });
        $('#filterGC').on('click', function() {
            var status = $(this).val();

            table.column(6).search(status).draw();
        });

        $('#filterDispatched').on('click', function() {
            var status = $(this).val();

            table.column(6).search(status).draw();
        });

        $('#filterDelivered').on('click', function() {
            var status = $(this).val();


            table.column(6).search(status).draw();
        });

        $('#filterCancelled').on('click', function() {
            var status = $(this).val();
            table.column(6).search(status).draw();
        });

        $('#filterCompleted').on('click', function() {
            var status = $(this).val();
            console.log('status', status);
            table.column(6).search(status).draw();
        });
        $('#filterCancelled').on('click', function() {
            var status = $(this).val();
            console.log('status', status);
            table.column(6).search(status).draw();
        });
        // $('#filterOrderClosed').on('click', function() {
        //     var status = $(this).val();
        //     console.log('status', status);
        //     table.column(6).search(status).draw();
        // });

        // Reset all filters when "All" button is clicked
        $('#filterAll').on('click', function() {
            table.search('').columns().search('').draw();
        });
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
    document.getElementById("printButton").addEventListener("click", function() {
        window.print();
    });
</script>