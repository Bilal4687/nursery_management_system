<?php
$current_page = "Completed Orders";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Completed Orders</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Completed Orders </li>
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
                        <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">
                                    <h3 class="card-title">Order Details</h3>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive">
                            <table class="table table-sm nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th style="display: none;">Created Data</th>
                                        <th>Order ID</th>
                                        <th>Order Date</th>
                                        <th>Variety Name</th>
                                        <th>Order Qty</th>
                                        <th>Customer Name</th>
                                        <th>Customer Address</th>
                                        <th>Sowing Date</th>
                                        <th>Order Status</th>
                                        <th>Delivery Date</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Adjusted SQL query to select only completed orders
                                    $sql = "SELECT 
                                                o.order_id, 
                                                o.created_date, 
                                                o.customer_name, 
                                                o.customer_mobile, 
                                                o.customer_address, 
                                                o.order_date, 
                                                o.delivery_date, 
                                                o.sowing_date, 
                                                o.order_status, 
                                                oi.order_item_id, 
                                                oi.item_id, 
                                                im.item_name,  
                                                oi.quantity, 
                                                oi.price 
                                            FROM 
                                                orders o 
                                            INNER JOIN 
                                                order_items oi ON o.order_id = oi.order_id
                                            INNER JOIN 
                                                items_master im ON oi.item_id = im.item_id 
                                                WHERE o.order_status = 'Completed' AND o.customer_name != 'Buffer Order'";


                                    $result = $conn->query($sql);

                                    // Check if there are any rows returned
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            // Convert order_date format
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
                                                <td>
                                                    <span class="badge" style="background-color : #7ED348; color: white;"><?= $row['order_status'] ?></span>
                                                </td>
                                                <td><?= $row['delivery_date'] ?></td>
                                                <td>
                                                    <!-- View item -->
                                                    <a class="btn btn-primary btn-sm rounded-pill order_details" data-toggle="modal" data-target="#order_details_modal" data-orderid="<?= $row['order_id'] ?>">
                                                        <i class="fa fa-eye fs-18"></i>
                                                    </a>
                                                    <!-- Edit item -->
                                                 
                                                </td>
                                            </tr>
                                    <?php
                                        }
                                    } else {
                                        // No data found message
                                        echo "<tr><td colspan='9'>No completed orders found</td></tr>";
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
        // Initialize Select2 within the modal
        $('#name').select2({
            dropdownParent: $('#add_order_model')
        });

        // Event listener for when a customer name is selected
        $('#name').on('change', function() {
            var customerId = $(this).find('option:selected').data('id');
            var mobileInput = $('#mobile');
            var addressTextarea = $('#address');

            if (customerId) {
                // AJAX call to fetch customer details based on the selected customer ID
                $.ajax({
                    url: 'actions/sale/get_customer_details.php',
                    type: 'GET',
                    data: {
                        id: customerId
                    },
                    dataType: 'json',
                    success: function(response) {
                        // Update mobile and address fields
                        mobileInput.val(response.customer_mobile);
                        addressTextarea.val(response.customer_village + ', ' + response.customer_taluka + ', ' + response.customer_district);
                    },
                    error: function(xhr, status, error) {
                        console.error("Failed to fetch customer details. Status: " + xhr.status);
                    }
                });
            } else {
                // Reset fields if no customer is selected
                mobileInput.val("");
                addressTextarea.val("");
            }
        });
    });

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
            $('#OrderClosed').attr('data-orderid', order_id);  // Add this line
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
                    console.log('response 222', response.UTRNo);
                    // Update order details in the modal
                    $('.order_id').text(response.order_id);
                    $('.order_date').text(response.order_date);
                    $('.customer_name').text(response.customer_name);
                    $('.customer_mobile').text(response.customer_mobile);
                    $('.order_status').text(response.order_status).addClass('badge').css({"background-color": "#7ED348", "color": "white"});
                    $('.customer_address').text(response.customer_address);
                    $('.imName').text(response.category_name);
                    $('.category_name').text(response.item_name);
                    $('.qty').text(response.quantity);
                    $('.order_date').text(response.order_date);
                    $('.del_date').text(response.delivery_date);
                    $('.adv_amnt').text(response.advance_payment + ' (' + response.payment_mode + ')');
                    $('.price').text(response.price);
                    $('.total_amount').text(response.total_amount);
                    $('.balance').text(response.balance);
                    $('.delivery_mode').text(response.delivery_mode);
                    $('.payment_mode').text(response.payment_mode);
                    $('.lot_nos').text(response.lot_nos);
                    // Show or hide UTR No. field based on its presence in the response
                    if (response.payment_mode == 'UPI' && response.UTRNo) {
                        $('.view_utr-field').show();
                        $('.viewUtrNo').text(response.UTRNo);
                    } else if (response.payment_mode == 'Cheque' || response.payment_mode == 'NetBanking' && response.cheque_no) {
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

$(document).on('click', '#OrderClosed', function() {
    var order_id = $(this).data('orderid');
    
    Swal.fire({
        title: 'Are you sure?',
        text: "You are about to close this order.",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Yes, close it!'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                type: "POST",
                url: "actions/sale/ClosedOrder/update_final_status.php",
                data: { order_id: order_id, status: 'Order Closed' },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        Swal.fire(
                            'Closed!',
                            'Order status has been updated to "Order Closed".',
                            'success'
                        ).then(() => {
                            location.reload(); // Reloads the current page
                        });
                    } else {
                        Swal.fire(
                            'Failed!',
                            'Could not update order status. Please try again.',
                            'error'
                        );
                    }
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    Swal.fire(
                        'Error!',
                        'An error occurred: ' + textStatus,
                        'error'
                    );
                    console.error("AJAX Error: " + textStatus, errorThrown);
                }
            });
        }
    });
});


</script>
