<?php
$current_page = "Dispatch & Delivery Orders";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

?>
<style>
    .btn-demand {
        background: #ffaa08;
    }

    .btn-demand:hover {
        background: #d0f969;
    }
</style>
<!-- Preloader -->
<div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>" alt="App logo" width="360">
</div>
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
    <!-- curve-card -->
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body table-responsive ">
                            <table class="table nowrap" id="example1">

                                <thead>
                                    <tr>
                                        <th style="display: none;">Order Status</th>
                                        <th style="display: none;">Created Data</th>
                                        <th>#</th>
                                        <th>Order ID</th>
                                        <th>Delivery Date</th>
                                        <th>Customer Name</th>
                                        <th>Mobile No</th>
                                        <th>Variety Name</th>
                                        <th>Qty</th>
                                        <th>Delivery Mode</th>
                                        <th>Order Status</th>
                                        <th>Order Date & Time</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <?php
                                function formatDateRangeNew($delivery_date)
                                {
                                    // Split date ranges (if any)
                                    $dateRange = explode(' - ', $delivery_date);

                                    // Iterate over each date in the range and format it
                                    $formattedRange = array_map(function ($date) {
                                        // Check the date format and convert to DateTime object
                                        if (DateTime::createFromFormat('Y-m-d', $date)) {
                                            $dateObj = DateTime::createFromFormat('Y-m-d', $date);
                                        } elseif (DateTime::createFromFormat('d-M-Y', $date)) {
                                            $dateObj = DateTime::createFromFormat('d-M-Y', $date);
                                        } elseif (DateTime::createFromFormat('d-m-Y', $date)) {
                                            $dateObj = DateTime::createFromFormat('d-m-Y', $date);
                                        } else {
                                            return $date; // Return as-is if none of the formats match
                                        }
                                        // Convert to DD-MMM-YYYY format
                                        return $dateObj->format('d-M-Y');
                                    }, $dateRange);

                                    // Join back the range if it was split, or return the formatted date
                                    return implode(' - ', $formattedRange);
                                }

                                ?>

                                <tbody>
                                    <?php
                                    $sql = "SELECT DISTINCT
                                            o.order_id, o.created_date, o.customer_name, o.customer_mobile, o.customer_address, o.delivery_mode, 
                                            o.order_date, o.delivery_date, o.total_amount, o.advance_payment, o.balance, 
                                            o.order_status, oi.order_item_id, oi.item_id, im.item_name, oi.quantity, oi.price,
                                            (CASE WHEN t.order_id IS NOT NULL THEN TRUE ELSE FALSE END) AS has_transport,
                                            (CASE WHEN d.order_id IS NOT NULL THEN TRUE ELSE FALSE END) AS has_delivery
                                        FROM 
                                            orders o 
                                        INNER JOIN 
                                            order_items oi ON o.order_id = oi.order_id 
                                        INNER JOIN items_master im ON oi.item_id = im.item_id 
                                        INNER JOIN items_categories ic ON im.category_id = ic.category_id 
                                        INNER JOIN items_variations iv ON im.variation_id = iv.variation_id
                                        LEFT JOIN 
                                            transports t ON o.order_id = t.order_id
                                        LEFT JOIN 
                                            delivery d ON o.order_id = d.order_id
                                        WHERE 
                                            o.order_status IN ('Processing-G&C', 'Dispatched', 'Delivered') 
                                            -- o.order_status IN ('Processing-G&C', 'Processing-S&G', 'Dispatched', 'Delivered') 
                                        ORDER BY o.created_date DESC;";

                                    $result = $conn->query($sql);
                                    $so = 1;

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            $order_date = formatDateRangeNew($row['order_date']);
                                            $delivery_date = formatDateRangeNew($row['delivery_date']);
                                            $created_date = $row['created_date'];
                                    ?>
                                            <tr>
                                                <td style="display: none;"><?php echo $row['order_status'] ?></td>
                                                <!-- <td style="display: none;"><?php echo $row['order_status'] == 'Processing-G&C' || $row['order_status'] == 'Processing-S&G' ? 'Inprogress' : $row['order_status'] ?></td> -->
                                                <td style="display: none;"><?= $row['created_date'] ?></td>
                                                <td><?= $so; ?></td>
                                                <td><?= "ARV" . $row['order_id']; ?></td>
                                                <td><?= $delivery_date; ?></td>
                                                <td><?= $row['customer_name'] ?></td>
                                                <td><?= $row['customer_mobile'] ?></td>
                                                <td><b><?= $row['item_name'] ?></b></td>
                                                <td><b><?= $row['quantity'] ?></b></td>
                                                <td><b>
                                                        <?php
                                                        if ($row['delivery_mode'] === 'With Delivery') {
                                                            echo 'जागेवर';  // Display जागेवर if With Delivery
                                                        } elseif ($row['delivery_mode'] === 'Without Delivery') {
                                                            echo 'पोहोच';  // Display पोहोच if Without Delivery
                                                        } else {
                                                            echo htmlspecialchars($row['delivery_mode']);  // Fallback to original value
                                                        }
                                                        ?>
                                                    </b></td>


                                                <td data-order-id="<?php echo $row['order_id']; ?>">
                                                    <select class="form-control ankur_order_status" name="order_status" id="ankur_order_status">
                                                        <option value="" selected disabled>Select</option>
                                                        <!-- <option value="Processing-G&C" <?php echo ($row['order_status'] == 'Processing-G&C' || $row['order_status'] == 'Processing-S&G') ? 'selected' : ''; ?> disabled>Inprogress</option> -->
                                                        <option value="Processing-G&C" <?php echo ($row['order_status'] == 'Processing-G&C') ? 'selected' : ''; ?> disabled>Processing-G&C</option>
                                                        <option value="Processing-S&G" <?php echo ($row['order_status'] == 'Processing-S&G') ? 'selected' : ''; ?> disabled>Processing-S&G</option>
                                                        <option value="Dispatched" <?php echo ($row['order_status'] == 'Dispatched') ? 'selected' : ''; ?>> Dispatched</option>
                                                        <option value="Delivered" <?php echo ($row['order_status'] == 'Delivered') ? 'selected' : ''; ?>> Delivered</option>
                                                        <option value="Completed" <?php echo ($row['order_status'] == 'Completed') ? 'selected' : ''; ?>> Completed</option>
                                                    </select>
                                                </td>
                                                <td><?= $order_date; ?></td>
                                                <td>
                                                    <button class="order_details btn btn-sm btn-primary rounded-pill" data-toggle="modal" data-target="#orderModal" data-orderid="<?= $row['order_id'] ?>"><i class="fa fa-eye fs-18"></i></button>

                                                    <?php if (($row["has_delivery"] == 0)) : ?>
                                                        <a class="btn btn-sm btn-demand rounded-pill" href="dd_officer_edit_order.php?id=<?= $row['order_id']; ?>" data-toggle="tooltip" data-placement="top" title="Edit">
                                                            <i class="fa-solid fa-arrow-right fs-18"></i>
                                                        </a>
                                                    <?php endif; ?>

                                                    <?php if (($row["has_transport"] == 0) && ($row["has_delivery"] == 1) && ($row["order_status"] == "Dispatched") && ($row['delivery_mode'] == 'With Delivery')) : ?>
                                                        <a class="btn btn-secondary btn-sm rounded-pill" href="transport.php?id=<?= $row['order_id']; ?>" data-id="<?= $row['order_id'] ?>" data-toggle="tooltip" data-placement="top" title="Add Transport">
                                                            <i class="fa-solid fa-truck-arrow-right"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                    <?php
                                            $so++;
                                        }
                                    } else {
                                        echo "<tr><td colspan='8'>No data found</td></tr>";
                                    }
                                    ?>
                                </tbody>

                            </table>
                        </div>
                        <!-- /.card-body -->
                    </div>
                </div>
            </div>
        </div>
</div>
</section>
</div>

<?php require('includes/footer.php'); ?>
<script src="ajax/dd_officer/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require_once('models/dd_officer/add_order_modal.php'); ?>
<?php require_once('models/dd_officer/order_details_modal.php'); ?>

<script src="ajax/dd_officer/manage_job.js"></script>
<script src="ajax/dd_officer/delete_job.js"></script>
<script>
    $(document).ready(function() {
        $('#example1_wrapper').find('.col-md-6:first-child').append(`
                <div class="" role="group" aria-label="Basic example">
                   <button type="button" id="filterGC" value="Processing-G&C" class="btn btn-sm" style="background-color: #ffa213; color: black;">Processing-G&C</button>
                    <button type="button" id="filterDispatched" value="Dispatched" class="btn btn-sm" style="background-color: #97E7E5; color: black;">Dispatched</button>
                    <button type="button" id="filterDelivered" value="Delivered" class="btn btn-sm" style="background-color: #009DD1; color: white;">Delivered</button>
                    <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
                </div>
            `);
    });
</script>
<script>
    $(document).ready(function() {

        $('body').on('click', '.order_details', function(e) {
            var order_id = $(this).data('orderid');
            console.log('order_id NEW', order_id);

            // Set order_id attribute for Generate Invoice button
            $('.generate_invoice').attr('data-orderid', order_id);
            console.log('order_id', order_id);
            // Perform AJAX request to fetch order details
            $.ajax({
                type: "POST",
                url: "actions/dd_officer/fetch_order_details.php", // Adjust the path to your PHP file
                data: {
                    order_id: order_id
                },
                dataType: 'json',
                success: function(response) {
                    console.log('response', response);
                    $('.order_id').text(response.order_id);
                    // $('.order_date').text(response.order_date);
                    // $('.customer_name').text(response.customer_name);
                    // $('.customer_mobile').text(response.customer_mobile);
                    // $('.order_status').text(response.order_status).addClass('badge badge-primary');
                    // $('.customer_address').text(response.customer_address);
                    // $('.imName').text(response.item_name);
                    // $('.category_name').text(response.category_name);
                    // $('.qty').text(response.quantity);
                    // $('.order_date').text(response.order_date);
                    // $('.del_date').text(response.delivery_date);
                    // $('.adv_amnt').text(response.advance_payment);
                    // $('.price').text(response.price);
                    // $('.total_amount').text(response.total_amount);
                    // $('.balance').text(response.balance);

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
                window.location.href = 'dd_officer_generate-recipt.php?id=' + order_id;
            } else {
                console.error('Order ID is missing.');
            }
        });
    });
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



    // Event handler for when the modal is shown
    $('#orderModal').on('show.bs.modal', function(event) {
        // Extract the order_id from the button that triggered the modal
        var button = $(event.relatedTarget);
        var order_id = button.data('orderid');

        // AJAX request to fetch order details dynamically
        $.ajax({
            url: 'actions/dd_officer/get_order_details.php', // PHP script to fetch order details
            type: 'GET',
            data: {
                order_id: order_id
            }, // Send order_id as data
            success: function(response) {
                // Display the order details inside the modal body
                $('.modal-body').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
</script>

<script>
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
</script>
<script>
    $(document).ready(function() {
        // Event listener for change event on #order_status select tag
        $('body').on('change', '.ankur_order_status', function() {
            var order_id = null; // Replace with a valid order_id value
            // Retrieve the corresponding order_id from the data attribute of the closest <tr> element
            order_id = $(this).closest('td').data('order-id');

            // Get the selected value from the select tag
            var new_status = $(this).val();

            console.log("order_id:", order_id);
            console.log("new_status:", new_status);

            // AJAX request to update lot_status in the database
            $.ajax({
                url: 'actions/dd_officer/update_order_status.php', // PHP script to handle the request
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
        var table = $('#example1').DataTable();

        // Apply the custom filter when "Filter Pending" button is clicked
        // $('#filterProcessing').on('click', function() {
        //     var SG = $(this).val();
        //     console.log('chk', SG);
        //     table.column(0).search(SG).draw();
        // });
        // $('#filterSG').on('click', function() {
        //     var SG = $(this).val();
        //     console.log('chk', SG);
        //     table.column(0).search(SG).draw();
        // });
        $('#filterGC').on('click', function() {
            var GC = $(this).val();
            console.log('chk', GC);
            table.column(0).search(GC).draw();
        });
        $('#filterDispatched').on('click', function() {
            var Dispatched = $(this).val();
            console.log('chk', Dispatched);
            table.column(0).search(Dispatched).draw();
        });

        $('#filterDelivered').on('click', function() {
            var Delivered = $(this).val();
            table.column(0).search(Delivered).draw();
        });

        // Apply the custom filter when "Filter All" button is clicked
        $('#filterAll').on('click', function() {
            table.search('').columns().search('').draw();
        });

        // Set default filter to "Processing-G&C"
        table.column(0).search('Processing-G&C').draw();
    });
</script>