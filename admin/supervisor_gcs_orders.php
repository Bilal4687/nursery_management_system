<?php
$current_page = "Supervisor GCS Orders";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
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
                    <!-- /.card-header -->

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
                        <div class="card-header">
                            <h5>Orders Detail</h5>
                        </div>
                        <div class="card-body table-responsive ">
                            <table class="table table-sm nowrap" id="example1">

                                <thead>
                                    <tr>
                                        <th style="display: none;">Created Data</th>
                                        <th>Order ID</th>
                                        <th>Order Date</th>
                                        <th>Variety Name</th>
                                        <th>Qty</th>
                                        <th>Customer Name</th>
                                        <th>Customer Address</th>
                                        <th>Sowing Date</th>
                                        <th style="display: none;">stat</th>
                                        <th>Order Status</th>
                                        <th>Delivery Date</th>
                                        <th>Action</th>

                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sql = "SELECT o.order_id,o.created_date, o.sowing_date, o.customer_name, o.customer_mobile, o.customer_address, o.order_date, o.delivery_date, o.total_amount, o.advance_payment, o.balance, o.order_status, oi.order_item_id, oi.item_id, oi.quantity, oi.price ,im.item_id , im.item_name
                                            FROM orders o 
                                            INNER JOIN order_items oi ON o.order_id = oi.order_id 	
                                            INNER JOIN items_master im ON oi.item_id = im.item_id
                                            WHERE o.order_status = 'Processing-S&G' OR o.order_status = 'Processing-G&C' ORDER BY o.order_id DESC";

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
                                                <td style="display: none;"><?= $row['order_status'] ?></td>

                                                <td>
                                                    <?php
                                                    $status = $row['order_status'];
                                                    $badge_class = '';
                                                    switch ($status) {
                                                        case 'Processing-S&G':
                                                            $badge_class = 'background-color: #f6de4b; color: black;';
                                                            break;
                                                        case 'Processing-G&C':
                                                            $badge_class = 'background-color: #ffa213; color: black';
                                                            break;
                                                        default:
                                                            $badge_class = 'background-color: #ffa213; color: black';
                                                            break;
                                                    }
                                                    ?>
                                                    <span class="badge" style="<?= $badge_class ?>"><?= $status ?></span>
                                                </td>
                                                <td><?= $row['delivery_date'] ?></td>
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
<?php require_once('models/supervisor_gcs/order/order_details_modal.php')  ?>

<script>
    $(document).ready(function() {
        $('#example1_wrapper').find('.col-md-6:first-child').append(`
                <div class="" role="group" aria-label="Basic example">
                    <button type="button" id="filterSG" value="Processing-S&G" class="btn btn-sm" style="background-color: #f6de4b; color: black;">Processing-S&G</button>
                    <button type="button" id="filterGC" value="Processing-G&C" class="btn btn-sm" style="background-color: #ffa213; color: black;">Processing-G&C</button>
                    <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
                </div>
            `);
    });
</script>

<script>
    $(document).ready(function() {
        $('body').on('click', '.order_details', function(e) {

            var order_id = $(this).data('orderid');
            console.log('order_id', order_id);
            // Perform AJAX request to fetch order details
            $.ajax({
                type: "POST",
                url: "actions/supervisor_gcs/orders/fetch_order_details.php", // Adjust the path to your PHP file
                data: {
                    order_id: order_id
                },
                dataType: 'json',
                success: function(response) {
                    console.log('response', response);
                    $('.order_id').text('ARV' + response.order_id);
                    $('.order_date').text(response.order_date);
                    $('.customer_name').text(response.customer_name);
                    $('.customer_mobile').text(response.customer_mobile);
                    $('.order_status').text(response.order_status).addClass('badge');

                    if (response.order_status === 'Processing-S&G') {
                        $('.order_status').css({
                            'background-color': '#f6de4b',
                            'color': 'black'
                        });
                    } else if (response.order_status === 'Processing-G&C') {
                        $('.order_status').css({
                            'background-color': '#ffa213',
                            'color': 'black'
                        });
                    } else {
                        // Optional: If no match, you can set a default style
                        $('.order_status').css({
                            'background-color': '', // Reset to default
                            'color': '' // Reset to default
                        });
                    }

                    $('.customer_address').text(response.customer_address);
                    $('.imName').text(response.item_name);
                    $('.category_name').text(response.category_name);
                    $('.qty').text(response.quantity);
                    $('.order_date').text(response.order_date);
                    $('.del_date').text(response.delivery_date);
                    $('.adv_amnt').text(response.advance_payment);
                    $('.price').text(response.price);
                    $('.total_amount').text(response.total_amount);
                    $('.balance').text(response.balance);
                    // var tableBody = $('.table tbody');

                    // tableBody.empty(); // Clear existing rows

                    // // Create a single row for the order item
                    // var row = $('<tr>');
                    // row.append($('<td>').text(response.item_name)); // Item name
                    // row.append($('<td>').text(response.quantity)); // Quantity
                    // row.append($('<td>').text(response.price)); // Price
                    // tableBody.append(row); // Append row to table body

                    //I wanted to append fetched data here 

                },
                error: function(jqXHR, textStatus, errorThrown) {
                    // Handle error if needed
                    console.error("AJAX Error: " + textStatus, errorThrown);
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Store the initial value of the status dropdown when the page loads

        function updateDropdownBgColor(selectElement) {
            var selectedValue = selectElement.val();
            selectElement.removeClass('bg-info bg-primary'); // Remove existing background color classes
            if (selectedValue === 'Processing-S&G') {
                selectElement.addClass('bg-info');
            } else if (selectedValue === 'Processing-G&C') {
                selectElement.addClass('bg-primary');
            }
        }

        // Update the background color when the page loads
        $('.order-status-select').each(function() {
            updateDropdownBgColor($(this));
        });

        var initialStatusValue = $('.order-status-select').val();

        // Handle change event for status dropdown
        $('body').on('change', '.order-status-select', function(e) {

            var order_id = $(this).data('orderid');
            var new_status = $(this).val();
            // Update the background color based on the new value
            updateDropdownBgColor($(this));
            // Display confirmation dialog using SweetAlert2
            Swal.fire({
                title: 'Are you sure?',
                text: "To move selected batch/lot to the next level!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, confirm it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed, update the lot status
                    updateLotStatus(order_id, new_status);
                } else {
                    // User canceled, revert the dropdown value to the initial value
                    $('.order-status-select').val(initialStatusValue);
                    // Update the background color based on the initial value
                    updateDropdownBgColor($('.order-status-select'));
                }
            });
        });

        // Function to update lot status via AJAX
        function updateLotStatus(order_id, new_status) {
            $.ajax({
                url: 'actions/supervisor_gcs/orders/update_order_status.php', // Replace with the actual endpoint
                type: 'POST',
                data: {
                    order_id: order_id,
                    new_status: new_status
                },
                success: function(response) {
                    // Handle success response
                    console.log('Status updated successfully:', response);
                    toastr.info("Record updated!");
                },
                error: function(xhr, status, error) {
                    // Handle error response
                    console.error('Error updating status:', error);
                    toastr.error("Failed to update record!");
                }
            });
        }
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

    //model for task get project id
</script>
<script>
    $(document).ready(function() {
        var table = $('#example1').DataTable();

        // Apply the custom filter when "Filter Pending" button is clicked
        $('#filterSG').on('click', function() {
            var SG = $(this).val();
            console.log('chk', SG);
            table.column(8).search(SG).draw();
        });

        $('#filterGC').on('click', function() {

            var GC = $(this).val();
            table.column(8).search(GC).draw();
        });

        // Apply the custom filter when "Filter All" button is clicked
        $('#filterAll').on('click', function() {
            table.search('').columns().search('').draw();
        });
    });
</script>