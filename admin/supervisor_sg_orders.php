
    <?php
    $current_page = "Supervisor SG Orders";

    require('includes/header.php');
    require('includes/navbar.php');
    require('includes/sidebar.php');
    require('../config/function.php');



    ?>
    <style>
        /* .form-control{
            color: #ed0000 !important;
        
        } */
    </style>
    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">Customer Orders</h1>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                            <li class="breadcrumb-item active">Customer Orders</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <section class="content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-md-8">
                        <div class="card">
                            <h3 class="text-center">Todays Sowings Task<br><span style="font-size: 16px;">(आजचे पेरणी टास्क)</span></h3>
                            <?php
                            // SQL query to retrieve item names and their total quantities for orders with 'New Order' status
                            // echo   $itemsql = "SELECT im.item_name, 
                            //                     SUM(oi.quantity) AS total_quantity,
                            //                     SUM(oi.quantity) * 1.15 AS total_quantity_with_15_percent
                            //                     FROM orders o 
                            //                     INNER JOIN order_items oi ON o.order_id = oi.order_id 
                            //                     JOIN items_master im ON oi.item_name = im.item_name 
                            //                     JOIN items_categories ic ON im.category_id = ic.category_id 
                            //                     JOIN items_variations iv ON im.variation_id = iv.variation_id 
                            //                     WHERE o.order_status = 'New Order' 
                            //                     AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
                            //                     GROUP BY im.item_name
                            //                     ORDER BY total_quantity DESC;";

                            $itemsql = "SELECT 
                            oi.item_name, 
                            im.item_code,
                            ic.category_name,
                            oi.Price, 
                            oi.item_id AS item_id, 
                            o.order_date, 
                            o.delivery_date, 
                            o.sowing_date, 
                            o.created_date,
                            o.customer_name,
                            GROUP_CONCAT(DISTINCT oi.order_id ORDER BY oi.order_id) AS order_ids,
                            GROUP_CONCAT(DISTINCT CASE 
                                                        WHEN o.customer_name LIKE '%Buffer Order%' THEN oi.order_id 
                                                        ELSE NULL 
                                                    END ORDER BY oi.order_id) AS buffer_order_ids,
                            SUM(oi.quantity) AS total_quantity,
                            SUM(
                                CASE 
                                    WHEN o.customer_name NOT LIKE '%Buffer Order%' THEN oi.quantity * 1.15
                                    ELSE oi.quantity
                                END
                            ) AS total_quantity_with_15_percent
                        FROM 
                            orders o 
                        INNER JOIN 
                            order_items oi ON o.order_id = oi.order_id 
                        JOIN 
                            items_master im ON oi.item_id = im.item_id 
                        JOIN 
                            items_categories ic ON im.category_id = ic.category_id 
                        JOIN 
                            items_variations iv ON im.variation_id = iv.variation_id 
                        WHERE 
                            o.order_status = 'New Order' 
                            AND o.flag != 1 
                            AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
                        GROUP BY 
                            oi.item_name
                        ORDER BY 
                            total_quantity DESC;";

                            // $itemsql = "SELECT im.item_name, oi.Price, oi.item_id AS item_id, o.order_date, o.delivery_date, o.sowing_date, o.created_date,
                            //             GROUP_CONCAT(DISTINCT oi.order_id ORDER BY oi.order_id) AS order_ids,
                            //             GROUP_CONCAT(DISTINCT CASE 
                            //                                         WHEN o.customer_name LIKE '%Buffer Order%' THEN oi.order_id 
                            //                                         ELSE NULL 
                            //                                     END ORDER BY oi.order_id) AS buffer_order_ids,
                            //             SUM(oi.quantity) AS total_quantity,
                            //             SUM(oi.quantity) * 1.15 AS total_quantity_with_15_percent
                            //         FROM orders o 
                            //         INNER JOIN order_items oi ON o.order_id = oi.order_id 
                            //         JOIN items_master im ON oi.item_id = im.item_id 
                            //         JOIN items_categories ic ON im.category_id = ic.category_id 
                            //         JOIN items_variations iv ON im.variation_id = iv.variation_id 
                            //         WHERE o.order_status = 'New Order' AND o.flag != 1 
                            //         AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
                            //         GROUP BY im.item_name
                            //         ORDER BY total_quantity DESC;";
                            //    $itemsql = "SELECT im.item_name, 
                            //                     SUM(oi.quantity) AS total_quantity,
                            //                     SUM(oi.quantity) * 1.15 AS total_quantity_with_15_percent
                            //                     FROM orders o 
                            //                     INNER JOIN order_items oi ON o.order_id = oi.order_id 
                            //                     JOIN items_master im ON oi.item_id = im.item_id 
                            //                     JOIN items_categories ic ON im.category_id = ic.category_id 
                            //                     JOIN items_variations iv ON im.variation_id = iv.variation_id 
                            //                     WHERE o.order_status = 'New Order' 
                            //                     AND CURRENT_DATE() >= STR_TO_DATE(o.sowing_date, '%Y-%m-%d')
                            //                     GROUP BY im.item_name
                            //                     ORDER BY total_quantity DESC;";
                            $srto = 1;
                            $totalOrderQty = 0; // Initialize total order quantity
                            $totalSowingQty = 0; // Initialize total sowing quantity
                            $itemsresult = $conn->query($itemsql);

                            // Check if there are rows returned from the query
                            if ($itemsresult->num_rows > 0) {
                                // Output table structure
                                echo "<table class='table table-sm table-bordered table-hover'>";
                                // echo "<tr><th class='text-center'>Sr.No</th>
                                //     <th style='text-align:center;'>Item Name <br><span style='font-size: 16px;font-weight:500;'>(ोाच जात)</span></th>
                                //     <th style='text-align:center'>Total Order Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्ड रोपांची सं्या)</span></th><th style='text-align:center'>Total Sowing Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्डर ी परण संखया)</span></th>
                                //     <th style='text-align:center'>Balance Seed Sowing Qty<br><span style='font-size: 16px;font-weight:500;'>(उरेले बी ेरणी )</span></th>
                                //     <th style='text-align:center'>Total Sowing Quantity<br><span style='font-size: 16px;font-weight:500;'>(ऑ्डर + रलेले ब पेरी )</span></th>
                                //     </tr>
                                //     ";
                                echo "<tr>
                                        <th class='text-center'>Sr.No</th>
                            <th style='text-align:center;'>Crop Name<br><span style='font-size: 16px;font-weight:500;'>(रोपांचे नाव)</span></th>
                                        <th style='text-align:center;'>Variety Name <br><span style='font-size: 16px;font-weight:500;'>(रोपांची जात)</span></th>
                                        <th style='text-align:center'>Total Order Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्डर ची संख्या)</span></th><th style='text-align:center'>Total Sowing Qty<br><span style='font-size: 16px;font-weight:500;'>(ऑर्डर पेरणी संख्या)</span></th>
                                        <th style='text-align:center'>Action</th>
                                    </tr>
                                    ";

                                // Output data rows
                                while ($itemsrow = $itemsresult->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td class='text-center'>" . $srto . "</td>";
                                    echo "<td class='text-center'>" . $itemsrow['category_name'] . "</td>";
                                    echo "<td class='text-start'>" . $itemsrow['item_name'] . "</td>";
                                    echo "<td class='text-center'>" . $itemsrow['total_quantity'] . "</td>";
                                    echo "<td class='text-center'>" . round($itemsrow['total_quantity_with_15_percent']) . "</td>";
                                    // echo "<td class='text-center'>" .  'p' . "</td>";
                                    // echo "<td class='text-center'>" . 'p' . "</td>";
                                    // Add button with data attributes for Buffer Order IDs
                                    echo "<td class='text-center'> 
                                    <button type='button' 
                                            class='btn btn-sm btn-primary request-material-btn' 
                                            data-toggle='modal' 
                                            data-target='#add_sowing_model' 
                                            data-customer-name='" . htmlspecialchars($itemsrow['customer_name'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-item-name='" . htmlspecialchars($itemsrow['item_name'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-item-id='" . htmlspecialchars($itemsrow['item_id'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-item-code='" . htmlspecialchars($itemsrow['item_code'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-price='" . htmlspecialchars($itemsrow['Price'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-total-quantity='" . htmlspecialchars($itemsrow['total_quantity'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-estimated-quantity='" . htmlspecialchars(round($itemsrow['total_quantity_with_15_percent']), ENT_QUOTES, 'UTF-8') . "' 
                                            data-buffer-order-ids='" . htmlspecialchars($itemsrow['buffer_order_ids'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-order-date='" . htmlspecialchars($itemsrow['order_date'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-delivery-date='" . htmlspecialchars($itemsrow['delivery_date'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-sowing-date='" . htmlspecialchars($itemsrow['sowing_date'], ENT_QUOTES, 'UTF-8') . "' 
                                            data-created-date='" . htmlspecialchars($itemsrow['created_date'], ENT_QUOTES, 'UTF-8') . "'
                                            data-order_ids='" . htmlspecialchars($itemsrow['order_ids'], ENT_QUOTES, 'UTF-8') . "'>
                                        Request Material
                                    </button>
                                </td>";


                                    echo "</tr>";
                                    // Increment totals
                                    $totalOrderQty += $itemsrow['total_quantity'];
                                    $totalSowingQty += round($itemsrow['total_quantity_with_15_percent']);


                                    $srto++;
                                }
                                // Add the footer for totals
                                echo "<tfoot>
                                            <tr>
                                                <td colspan='3' class='text-right'><strong>Total:</strong></td>
                                                <td class='text-center'><strong>" . $totalOrderQty . "</strong></td>
                                                <td class='text-center'><strong>" . $totalSowingQty . "</strong></td>
                                                <td></td>
                                            </tr>
                                        </tfoot>";
                                echo "</table>";
                            } else {
                                echo "<span class='text-center mb-2'>No results found</span>";
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- curve-card -->
        <section class="content">
            <div class="container-fluid">

                <div class="col-md-12">
                    <div class="card">
                        <!-- <div class="card-header">
                                <div class="row justify-content-between">
                                    <div class="col-md-4">
                                    </div>
                                    <div class="col-md-1">
                                        <button type="button" data-toggle="tooltip" data-placement="top" title="Add New Order" class="btn btn-md add-button  add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                            Add Order</button>
                                    </div>
                                </div>
                            </div> -->

                        <!-- /.card-header -->

                        <div class="card-body table-responsive ">
                            <table class="table table-sm nowrap" id="OrdersTable">

                                <thead>
                                    <tr>
                                        <th style="display: none;">Created Data</th>
                                        <th>Order ID</th>
                                        <th>Order Date</th>
                                        <th>Variety Name</th>
                                        <th>Quantity</th>
                                        <th>Customer Name</th>
                                        <th>Customer Address</th>
                                        <th>Sowing Date</th>
                                        <th style="display: none;">stat</th>
                                        <th>Delivery Date</th>
                                        <th>Order Status</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php

                                    $sql = "SELECT o.is_today_delivered, o.order_id,o.created_date, o.sowing_date, o.customer_name, o.customer_mobile, o.customer_address, o.order_date, o.delivery_date, o.total_amount, o.advance_payment, o.balance, o.order_status, oi.order_item_id, oi.item_id, oi.quantity, oi.price ,im.item_id , im.item_name
                                    FROM orders o 
                                    INNER JOIN order_items oi ON o.order_id = oi.order_id 	
                                    INNER JOIN items_master im ON oi.item_id = im.item_id
                                    WHERE o.order_status = 'Processing-S&G' OR o.order_status = 'New Order' ORDER BY o.order_id DESC";


                                    $result = $conn->query($sql);

                                    // Check if there are any rows returned
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            $formatted_order_date = date('d-M-Y', strtotime($row['order_date']));
                                            $row['order_date'] = $formatted_order_date;

                                            // Convert delivery_date format
                                            $delivery_date_range = $row['delivery_date'];
                                            $delivery_dates = explode(" - ", $delivery_date_range);
                                            $formatted_delivery_dates = [];
                                            foreach ($delivery_dates as $date) {
                                                $formatted_delivery_dates[] = date('d-M-Y', strtotime($date));
                                            }
                                            $formatted_delivery_date_range = implode(" - ", $formatted_delivery_dates);
                                            $row['delivery_date'] = $formatted_delivery_date_range;

                                            // Convert sowing_date format
                                            $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                            $row['sowing_date'] = $formatted_sowing_date;
                                    ?>
                                            <tr>
                                                <td style="display: none;"><?= $row['created_date'] ?></td>
                                                <td><?= 'ARV' . $row['order_id'] ?></td>
                                                <td><?= $row['order_date'] ?></td>
                                                <td><?= $row['item_name'] ?></td>
                                                <td><?= $row['quantity'] ?></td>
                                                <td><?= $row['customer_name'] ?></td>
                                                <td><?= $row['customer_address'] ?></td>
                                                <td><?= $row['sowing_date'] ?></td>
                                                <td style="display: none;"><?= $row['is_today_delivered'] == 1 ? 'Processing-S&G' : $row['order_status'] ?></td>
                                                <td><?= $row['delivery_date'] ?></td>
                                                <td>
                                                    <?php
                                                    $status = $row['order_status'];
                                                    $badge_class = '';
                                                    $badge_style = ''; // Initialize an empty variable for custom style

                                                    switch ($status) {
                                                        case 'Processing-S&G':
                                                            // Instead of setting a class, set a custom style for Processing-S&G
                                                            $badge_style = 'background-color: #f6de4b; color: #000;'; // You can adjust text color if needed
                                                            break;
                                                        case 'New Order':
                                                            $badge_class = 'badge-primary';
                                                            break;
                                                        default:
                                                            $badge_class = 'badge-light';
                                                            break;
                                                    }
                                                    // Check if the order is delivered today
                                                    // Check if the order is delivered today
                                                    if ($row['is_today_delivered'] == 1) {
                                                        $badge_style = 'background-color: #f6de4b; color: #000;'; // Override with custom color for today delivered
                                                        $status = 'Processing-S&G'; // Change status display to 'Processing-S&G'
                                                    }
                                                    ?>
                                                    <span class="badge <?= $badge_class ?>" style="<?= $badge_style ?>"><?= $row['is_today_delivered'] == 1  ? 'Processing-S&G' : $status ?></span>
                                                </td>
                                                <!-- <td>
                        <select class="form-control form-control-sm order-status-select" data-orderid="<?= $row['order_id'] ?>">
                            <option class="bg-info" value="Processing-S&G" <?= ($row['order_status'] === 'Processing-S&G') ? 'selected' : '' ?>>Processing-S&G</option>
                            <option class="bg-primary" value="Processing-G&C" <?= ($row['order_status'] === 'Processing-G&C') ? 'selected' : '' ?>>Processing-G&C</option>
                        </select>
                    </td> -->

                                                <td>
                                                    <a class="btn btn-primary btn-sm rounded-pill order_details" data-toggle="modal" data-target="#order_details_modal" data-orderid="<?= $row['order_id'] ?>">
                                                        <i class="fa fa-eye fs-18"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // No data found message
                                        echo "<tr><td colspan='8'>No data found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td colspan="1"><strong>Total:</strong></td>
                                        <td id="totalQualityA">0</td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
    </div>

    </section>
    </div>

    <?php require('includes/footer.php'); ?>
    <?php require('models/supervisor_sg/add_order_model.php'); ?>
    <?php require('models/supervisor_sg/add_request_modal.php');  ?>
    <script src="ajax/supervisor_sg/update_status.js"></script>
    <!-- /.content-wrapper -->
    <?php require_once('supervisor_sg_add_order_modal.php')  ?>
    <?php require_once('supervisor_sg_order_details_modal.php')  ?>


    <script src="ajax/supervisor_sg/fetch_category.js"></script>
    <script src="ajax/supervisor_sg/fetch_seed_items.js"></script>
    <script src="ajax/supervisor_sg/fetch_seed_packet_sizes.js"></script>
    <script src="ajax/supervisor_sg/fetch_trays.js"></script>
    <script src="ajax/supervisor_sg/fetch_coco.js"></script>
    <script>
        $(document).ready(function() {


            // Event handler for when the modal is shown
            $('body').on('click', '.order_details', function(e) {

                // Extract the order_id from the button that triggered the modal
                var button = $(this);
                var order_id = button.data('orderid');
                console.log('order_id', order_id);
                // AJAX request to fetch order details dynamically
                $.ajax({
                    url: 'actions/supervisor_sg/get_order_details.php', // PHP script to fetch order details
                    type: 'GET',
                    data: {
                        order_id: order_id
                    }, // Send order_id as data
                    success: function(response) {
                        console.log('AJAX Response:', response);
                        $('.modal-body').html(response);
                        $('#orderModal').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>
    <script>
        // Check if the session variable for status is set
        <?php
        if (isset($_SESSION['status'])) {
        ?>

            // Display the appropriate alert message based on the status
            <?php
            if ($_SESSION['status_code'] == 'success') {
            ?>
                toastr.success("<?php echo $_SESSION['status']; ?>");
            <?php
            } else if ($_SESSION['status_code'] == 'error') {
            ?>
                toastr.error("Error: <?php echo $_SESSION['status']; ?>");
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

    <!-- <script>
        document.addEventListener('DOMContentLoaded', function() {
            var selectElement = document.getElementById('ankur_order_status');

            selectElement.addEventListener('change', function() {
                var selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value === 'Pending') {
                    selectedOption.style.color = '#ed0000';
                } else {
                    selectedOption.style.color = ''; // Reset color if not 'Pending'
                }
            });
        });
    </script> -->
    <script>
        $(document).ready(function() {
            // Event listener for change event on #order_status select tag
            $('body').on('change', '.ankur_order_status', function() {
                alert("would you like change?")
                var order_id = null; // Replace with a valid order_id value
                // Retrieve the corresponding order_id from the data attribute of the closest <tr> element
                order_id = $(this).closest('tr').data('order-id');

                // Get the selected value from the select tag
                var new_status = $(this).val();

                console.log("order_id:", order_id);
                console.log("new_status:", new_status);

                // AJAX request to update lot_status in the database
                $.ajax({
                    url: 'actions/supervisor_sg/update_order_status.php', // PHP script to handle the request
                    type: 'POST',
                    data: {
                        order_id: order_id,
                        new_status: new_status
                    }, // Send order_id and new_status as data
                    dataType: 'json', // Expect JSON response
                    success: function(response) {
                        // Check the status in the response
                        if (response.status === 'success') {
                            toastr.success(response.message);

                            // After a successful update of the lot status, reload the page after 1 second
                            setTimeout(function() {
                                location.reload(); // Reload the page
                            }, 1000);

                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(xhr.responseText);
                    }
                });
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('#OrdersTable').DataTable({
                // Your DataTable configuration here...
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

                    // Function to parse integer values
                    var intVal = function(i) {
                        return typeof i === 'string' ?
                            i.replace(/[\$,]/g, '') * 1 :
                            typeof i === 'number' ? i : 0;
                    };

                    // Calculate total trays for the current page
                    var totalTrays = api.column(4, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(a, b) {
                            return intVal(a) + intVal(b);
                        }, 0);

                    $('#totalQualityA').html('<strong>' + totalTrays + '</strong>');
                }
            }).buttons().container().appendTo('#OrdersTable_wrapper .col-md-6:eq(0)');

            // Adding filter buttons
            $('#OrdersTable_wrapper').find('.col-md-6:first-child').append(`
        <div class="" role="group" aria-label="Basic example">
            <button type="button" id="filterNewOrder" value="New Order" class="btn btn-sm btn-primary">New Order</button>
            <button type="button" id="filterSG" value="Processing-S&G" class="btn btn-sm" style="background-color: #f6de4b; color: #000;">Processing-S&G</button>
            <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
        </div>
    `);
            var table = $('#OrdersTable').DataTable();
            // Filter buttons event handlers
            $('#filterSG').on('click', function() {
                var SG = $(this).val();
                table.column(10).search(SG).draw(); // Change index to match the Order Status column
            });

            $('#filterNewOrder').on('click', function() {
                var GC = $(this).val();
                table.column(10).search(GC).draw(); // Change index to match the Order Status column
            });

            $('#filterAll').on('click', function() {
                table.search('').columns().search('').draw();
            });


        });
    </script>
    <!-- <script type="text/javascript">
            setTimeout(function(){
                location.reload();
            }, 10000); // 30000 milliseconds = 30 seconds
        </script> -->
    <!-- New Script Section   -->
    <script>
        function fetchItems(categoryId) {
            $.ajax({
                url: 'actions/supervisor_sg/orders/fetch_items.php', // Replace with the URL of your PHP script to fetch items
                type: 'POST',
                data: {
                    category_id: categoryId
                },
                dataType: 'json',
                success: function(response) {
                    $('#item_name').empty(); // Clear previous options
                    if (response && response.length > 0) {
                        response.forEach(function(item) {
                            $('#item_name').append('<option value="' + item.item_id + '">' + item.item_name + '(' + item.item_code + ')' + '</option>');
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
        $(document).ready(function() {
            // Listen for the 'Request Material' button click event
            $('.request-material-btn').click(function() {
                // Get the data attributes from the clicked button
                var itemId = $(this).data('item-id');
                var CustomerName = $(this).data('customer-name');
                var itemName = $(this).data('item-name');
                var itemCode = $(this).data('item-code');
                var price = $(this).data('price');
                var orderQuantity = $(this).data('total-quantity');
                var estimatedQuantity = $(this).data('estimated-quantity');
                var bufferOrderId = $(this).data('buffer-order-ids');
                var orderDate = $(this).data('order-date');
                var deliveryDate = $(this).data('delivery-date');
                var sowingDate = $(this).data('sowing-date');
                var createdDate = $(this).data('created-date');
                var order_ids = $(this).data('order_ids');


                // $('#totalQuantityInput').val(orderQuantity);
                $('#estimatedQuantityInput').val(estimatedQuantity);

                // Display the selected quantities in the modal
                $('#itemNameInput').text(itemName);
                $('#itemCode').text(itemCode);
                $('#orderQuantity').text(orderQuantity);
                $('#estimatedQuantity').text(estimatedQuantity);
                $('#bufferOrderId').val(bufferOrderId);
                // Display the selected dates in the modal
                $('#orderDate').val(orderDate);
                $('#deliveryDate').val(deliveryDate);
                $('#sowingDate').val(sowingDate);
                $('#createdDate').val(createdDate);
                $('#item_name_for_buffer_order').val(itemName);
                $('#item_id').val(itemId);
                $('#price').val(price);
                $('#order_ids').val(order_ids);
                $('#customer_name').val(CustomerName);



            });
        });
    </script>

<script>
    // Disable the submit button once it's clicked
    document.getElementById('submitBtn').addEventListener('click', function(event) {
        var submitBtn = document.getElementById('submitBtn');
        
        // Disable the button to prevent multiple clicks
        submitBtn.disabled = true;

        // Change the button text to indicate submission
        submitBtn.innerHTML = 'Submitting...';  // You can change the text as you like
        
        // Now, submit the form manually
        var form = submitBtn.closest('form'); // Find the closest form element
        form.submit();  // Submit the form programmatically
    });
</script>
