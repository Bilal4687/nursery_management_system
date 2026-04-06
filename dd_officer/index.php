<?php $current_page = "DD Officer Dashboard"; // Set the current page title
require('includes/header.php'); ?>
<!-- Preloader -->
<div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake"
        src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>"
        alt="App logo" width="360">
</div>
<!-- Navbar -->
<?php require('includes/navbar.php'); ?>
<!-- /.navbar -->
<!-- Main Sidebar Container -->
<?php require('includes/sidebar.php'); ?>
<!-- /.sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 ">
                <div class="col-sm-12">
                    <h1 class="m-0"><?= $current_page ?></h1>
                </div><!-- /.col -->
                <!-- <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active"><?= $current_page ?></li>
                    </ol>
                </div> -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <?php

    require('dashboard_content.php');
    ?>
    <!--end Main content -->

</div>
<!-- /.content-wrapper -->

<?php require('includes/footer.php'); ?>


<script src="ajax/delete_job.js"></script>
<script src="ajax/manage_job.js"></script>

<script>
    $(document).ready(function () {

        // Handle click event for eye buttons
        $('.eye-button').on('click', function () {
            const orderIds = $(this).data('order-ids');

            $.ajax({
                url: 'actions/StockForecast/only_order_more_detail.php',
                type: 'GET',
                data: {
                    order_ids: orderIds
                },
                dataType: 'json',
                success: function (data) {
                    console.log('data', data);

                    $('#orderDetailsBody').empty();
                    let totalOrderQty = 0;

                    data.forEach(order => {

                        // Decide badge color based on order status
                        let badgeColor;
                        switch (order.order_status) {
                            case 'New Order':
                                badgeColor = '#007bff';
                                textColor = '#fff';
                                break;
                            case 'Processing-S&G':
                                badgeColor = '#f6de4b';
                                textColor = '#000';
                                break;
                            case 'Processing-G&C':
                                badgeColor = '#ffa213';
                                 textColor = '#000';
                                break;
                            case 'Dispatched':
                                badgeColor = '#97E7E5';
                                textColor = '#fff';
                                break;
                            case 'Delivered':
                                badgeColor = '#009DD1';
                                textColor = '#fff';
                                break;
                            case 'Cancelled':
                                badgeColor = '#dc3545';
                                textColor = '#fff';
                                break;
                            default:
                                badgeColor = '#f8f9fa';
                                 textColor = '#000';
                        }

                        $('#orderDetailsBody').append(`
                        <tr>
                            <td class="text-center">ARV${order.order_id}</td>
                            <td class="text-center">${order.customer_name}</td>
                            <td class="text-center">${order.customer_mobile}</td>
                            <td class="text-center">${order.order_qty}</td>
                            <td class="text-center">
                                <span class="badge"
                                      style="background-color:${badgeColor}; color:${textColor};">
                                    ${order.order_status}
                                </span>
                            </td>
                        </tr>
                    `);

                        totalOrderQty += parseInt(order.order_qty);
                    });

                    $('#totalOrderQty').text(totalOrderQty);
                    $('#orderDetailsModal').modal('show');
                },
                error: function () {
                    alert('Failed to fetch order details. Please try again.');
                }
            });
        });

    });

</script>

<script>
    var table = $('#TargetSaleTable').DataTable({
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
        "footerCallback": function (row, data, start, end, display) {
            var api = this.api();

            // Helper function to extract integer values from table cells
            var intVal = function (i) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '').trim() * 1 : // Remove non-numeric characters
                    typeof i === 'number' ?
                        i : 0;
            };

            // Calculate total delivered quantity (column index 1)
            var totalDelivered = api
                .column(1, { page: 'current' }) // Correct column index
                .data()
                .reduce(function (a, b) {
                    return a + intVal(b); // Directly pass `b` as it's already numeric/plain text
                }, 0);

            // Calculate total pending quantity (column index 2)
            var totalPending = api
                .column(2, { page: 'current' }) // Correct column index
                .data()
                .reduce(function (a, b) {
                    return a + intVal(b); // Directly pass `b`
                }, 0);

            // Update the footer with the calculated totals
            $('#TotalDeliveredOrders').html('<strong>' + totalDelivered + '</strong>');
            $('#TotalPendingOrders').html('<strong>' + totalPending + '</strong>');
        }
    });
    // Trigger footerCallback on initial load
    table.draw();
</script>