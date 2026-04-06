<?php
$current_page = "Return Report";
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
                                    <div class="col-md-3">
                                        <label for="from_date">From Date</label>
                                        <input type="date" id="from_date" name="from_date" class="form-control" value="<?= isset($_GET['from_date']) ? $_GET['from_date'] : '' ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label for="to_date">To Date</label>
                                        <input type="date" id="to_date" name="to_date" class="form-control" value="<?= isset($_GET['to_date']) ? $_GET['to_date'] : '' ?>">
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
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Return Summary Card -->
                        
                            
                            <div class="card mb-3">
                            <div class="card-body">
                            <div class="d-flex justify-content-center align-items-center">
                                    <div class="d-flex align-items-center">
                                        <img src="https://ankurropvatika.com/app/assets/uploads/logos/AdminLTELogo.png" alt="Logo" style="margin-right: 15px; height: 80px;"> <!-- Adjust height as needed -->
                                        <div class="text-center">
                                            <h3 style="margin: 0;">
                                                <b>Return Summary</b>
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
                                    <div class="table-responsive">
                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example2">
                                            <thead>
                                                <tr>
                                                    <th>Sr No</th>
                                                    <th>Variety Name</th>
                                                    <th>Total Return Quantity</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Check if any filter is set
                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['order_status']) && $_GET['order_status'] != 'Select');

                                                if ($filters_applied) {
                                                    $where_conditions = ['oi.return_qty != 0 '];

                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                        $from_date = $_GET['from_date'];
                                                        $where_conditions[] = "oi.return_date >= '$from_date'";
                                                    }

                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                        $to_date = $_GET['to_date'];
                                                        $where_conditions[] = "oi.return_date <= '$to_date'";
                                                    }

                                                    $where_sql = '';
                                                    if (count($where_conditions) > 0) {
                                                        $where_sql = 'WHERE ' . implode(' AND ', array: $where_conditions);
                                                    }

                                                    // SQL query for summary (group by item_name)
                                                    $sql = "SELECT 
                                            oi.item_name AS variety_name, 
                                            SUM(oi.return_qty) AS total_return_qty
                                            FROM 
                                                order_items oi
                                            JOIN 
                                                orders o ON oi.order_id = o.order_id
                                            $where_sql
                                            GROUP BY 
                                                oi.item_name
                                            ORDER BY 
                                            total_return_qty DESC";

                                                    $result = $conn->query($sql);

                                                    // Check if there are any rows returned
                                                    if ($result->num_rows > 0) {
                                                        // Output data of each row
                                                        $sr_no = 1;
                                                        while ($row = $result->fetch_assoc()) {
                                                            // Output the summary table rows
                                                ?>
                                                            <tr>
                                                                <td><?= $sr_no ?></td>
                                                                <td><?= $row['variety_name'] ?></td>
                                                                <td><?= $row['total_return_qty'] ?></td>
                                                            </tr>
                                                <?php
                                                            $sr_no++;
                                                        }
                                                    } else {
                                                        // No data found message
                                                        echo "<tr><td colspan='3'>No data found</td></tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='3'>Please apply filters to see the return summary.</td></tr>";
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
                                    <h3 style="text-align: center;"><b>Return List</b></h3>
                                    <div class="table-responsive">
                                        <table class="table table-sm nowrap" style="margin: 0 auto; text-align: center;" id="example2">
                                            <thead>
                                                <tr>
                                                    <th>Sr no</th>
                                                    <th>Order ID</th>
                                                    <th>Order Date</th>
                                                    <th>Customer Name</th>
                                                    <th>Mobile No</th>
                                                    <th>Customer Address</th>
                                                    <th>Variety Name</th>
                                                    <th>Return Quantity</th>
                                                    <th>Return Date</th>
                                                    <th>Return Reason</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                // Check if any filter is set
                                                $filters_applied = isset($_GET['from_date']) || isset($_GET['to_date']) || (isset($_GET['order_status']) && $_GET['order_status'] != 'Select');

                                                if ($filters_applied) {
                                                    $where_conditions = ['oi.return_qty != 0 '];

                                                    if (isset($_GET['from_date']) && !empty($_GET['from_date'])) {
                                                        $from_date = $_GET['from_date'];
                                                        $where_conditions[] = "oi.return_date >= '$from_date'";
                                                    }

                                                    if (isset($_GET['to_date']) && !empty($_GET['to_date'])) {
                                                        $to_date = $_GET['to_date'];
                                                        $where_conditions[] = "oi.return_date <= '$to_date'";
                                                    }


                                                    // if (isset($_GET['order_status']) && $_GET['order_status'] != 'Select') {
                                                    //     if ($_GET['order_status'] == 'All') {
                                                    //         // Filter for only 'New Order' and 'Cancelled' statuses if 'All' is selected
                                                    //         $where_conditions[] = "(o.order_status = 'New Order' OR o.order_status = 'Cancelled')";
                                                    //     } else {
                                                    //         $order_status = $_GET['order_status'];
                                                    //         $where_conditions[] = "o.order_status = '$order_status'";
                                                    //     }
                                                    // }

                                                    $where_sql = '';
                                                    if (count($where_conditions) > 0) {
                                                        $where_sql = 'WHERE ' . implode(' AND ', $where_conditions);
                                                    }

                                                    $sql = "SELECT 
                                                    o.order_id,
                                                    o.customer_mobile,
                                                    o.customer_address,
                                                            o.customer_name, 
                                                            o.order_date, 
                                                            oi.return_qty, 
                                                            oi.item_name AS variety_name, 
                                                            oi.return_reason,
                                                            oi.return_date
                                                        FROM 
                                                            order_items oi
                                                        JOIN 
                                                            orders o ON oi.order_id = o.order_id
                                                            $where_sql ORDER BY oi.return_date DESC";

                                                    $result = $conn->query($sql);

                                                    // Check if there are any rows returned
                                                    if ($result->num_rows > 0) {
                                                        // Output data of each row
                                                        $sr_no = 1;
                                                        while ($row = $result->fetch_assoc()) {
                                                            // Convert order_date format
                                                            $formatted_order_date = date('d-M-Y', strtotime($row['order_date']));
                                                            $row['order_date'] = $formatted_order_date;
                                                            $formatted_return_date = date('d-M-Y', strtotime($row['return_date']));
                                                            $row['return_date'] = $formatted_return_date;

                                                ?>
                                                            <tr>
                                                                <td><?= $sr_no ?></td>
                                                                <td><?= 'ARV' . $row['order_id'] ?></td>
                                                                <td><?= $row['order_date'] ?></td>
                                                                <td><?= $row['customer_name'] ?></td>
                                                                <td><?= $row['customer_mobile'] ?></td>
                                                                <td style="text-wrap: wrap;"> <?= $row['customer_address'] ?></td>
                                                                <td><?= $row['variety_name'] ?></td>
                                                                <td><?= $row['return_qty'] ?></td>
                                                                <td><?= $row['return_date'] ?></td>
                                                                <td><?= $row['return_reason'] ?></td>
                                                            </tr>
                                                <?php
                                                            $sr_no++;
                                                        }
                                                    } else {
                                                        // No data found message
                                                        echo "<tr><td colspan='10'>No data found</td></tr>";
                                                    }
                                                } else {
                                                    echo "<tr><td colspan='10'>Please apply filters to see the order list.</td></tr>";
                                                }
                                                ?>
                                            </tbody>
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