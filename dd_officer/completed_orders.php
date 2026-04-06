<?php
$current_page = "Orders";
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
                            

<table id="completedOrderList" class="table nowrap" style="width:100%">
    <thead>
        <tr>
            <th style="display:none;">Order Status</th>
            <th style="display:none;">Created Date</th>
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
<script src="ajax/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require_once('add_order_modal.php'); ?>
<?php require_once('order_details_modal.php'); ?>

<script>

$(document).ready(function () {

    // Initialize DataTable first
    var table = $('#completedOrderList').DataTable({
        processing: true,
        serverSide: true,
        serverMethod: 'POST',
        ajax: {
            url: "actions/completed/completed_orders_fetch.php"
        },
        pageLength: 50,
        order: [[1, "desc"]],
        columns: [
            { data: "order_status", visible: false },
            { data: "created_date", visible: false },

            { data: "row_number" },
            { data: "order_id" },
            { data: "delivery_date" },
            { data: "customer_name" },
            { data: "customer_mobile" },
            { data: "item_name" },
            { data: "quantity" },
            { data: "delivery_mode" },
            { data: "order_status_dropdown" },
            { data: "order_date" },
            { data: "action" }
        ],

        /**
         * 👇 THIS EVENT FIRES AFTER THE TABLE WRAPPER IS GENERATED
         */
        initComplete: function () {

            // NOW the wrapper exists & we can safely append buttons
            $('#completedOrderList_wrapper .col-md-6:first').append(`
                <div role="group" aria-label="Basic example" class="ml-3">

                    <button type="button" id="filterGC" value="Processing-G&C" 
                        class="btn btn-sm" 
                        style="background-color: #ffa213; color: black;">
                        Processing-G&C
                    </button>

                    <button type="button" id="filterDispatched" value="Dispatched"
                        class="btn btn-sm" 
                        style="background-color: #97E7E5; color: black;">
                        Dispatched
                    </button>

                    <a href="completed_orders.php" class="btn btn-sm" 
                       style="background-color: #009DD1; color: white; text-decoration:none;">
                       Delivered
                    </a>

                    <button type="button" id="filterAll" value="All" 
                        class="btn btn-sm btn-secondary">
                        All
                    </button>

                </div>
            `);

            // Redirect logic
            $('#filterGC, #filterDispatched, #filterAll').on('click', function () {
                window.location.href = "orders.php";
            });
        }
    });

});

</script>

<script>
//  $(document).ready(function() {
//     $('#example1_wrapper').find('.col-md-6:first-child').append(`
//         <div class="" role="group" aria-label="Basic example">
//             <button type="button" id="filterGC" value="Processing-G&C" class="btn btn-sm" style="background-color: #ffa213; color: black;">Processing-G&C</button>
//             <button type="button" id="filterDispatched" value="Dispatched" class="btn btn-sm" style="background-color: #97E7E5; color: black;">Dispatched</button>

//             <a href="completed_orders.php" class="btn btn-sm" 
//                style="background-color: #009DD1; color: white; text-decoration:none;">
//                Delivered
//             </a>

//             <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
//         </div>
//     `);
// });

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
                url: "actions/fetch_order_details.php", // Adjust the path to your PHP file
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
                window.location.href = 'generate-recipt.php?id=' + order_id;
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
            url: 'actions/get_order_details.php', // PHP script to fetch order details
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
                url: 'actions/update_order_status.php', // PHP script to handle the request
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


