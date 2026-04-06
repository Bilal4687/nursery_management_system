<?php

$current_page = "Order Booking";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');


?>
<style>
    /* Define the blinking effect */
    @keyframes blink {
        0% {
            opacity: 1;
        }

        50% {
            opacity: 0;
        }

        100% {
            opacity: 1;
        }
    }

    /* Apply the blinking effect to the urgent quantity */
    .urgent-quantity {
        animation: blink 2s infinite;
        /* Blinking animation */
        text-align: center;
    }
</style>

<!-- Preloader -->
<div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake"
        src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>"
        alt="App logo" width="360">
</div>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Order Booking</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Order Booking</li>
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
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-md add-button  curve-card" data-toggle="modal"
                                        data-target="#add_order_model">
                                        <i class="fa fa-plus" aria-hidden="true"></i> Add New
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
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
                                        <th>Order Status</th>
                                        <th>Delivery Date</th>
                                        <th style="display: none;">Order Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Adjusted SQL query to exclude completed orders
                                    $sql = "SELECT  o.is_today_delivered,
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
                                                im.item_code,  
                                                oi.quantity, 
                                                oi.price 
                                            FROM 
                                                orders o 
                                            INNER JOIN 
                                                order_items oi ON o.order_id = oi.order_id
                                            INNER JOIN 
                                                items_master im ON oi.item_id = im.item_id 
                                            WHERE 
                                                o.order_status != 'Completed'
                                            ORDER BY o.created_date
                                            -- LIMIT 10
                                             ";

                                    $result = $conn->query($sql);

                                    // Check if there are any rows returned
                                    if ($result->num_rows > 0) {
                                        // Output data of each row
                                        while ($row = $result->fetch_assoc()) {
                                            // Convert delivery_date format
                                            $delivery_date_range = $row['delivery_date'];

                                            // First, check if the delivery date contains the expected delimiter " - "
                                            if (strpos($delivery_date_range, " - ") !== false) {
                                                $delivery_dates = explode(" - ", $delivery_date_range);

                                                // Check if explode returned two elements (start and end date)
                                                if (count($delivery_dates) === 2) {
                                                    // Parse the last delivery date
                                                    $last_delivery_date = $delivery_dates[1]; // Last date in the range
                                    
                                                    // Try to handle different date formats
                                                    try {
                                                        // Create DateTime object from the date string
                                                        $last_delivery_date_obj = DateTime::createFromFormat('d-M-Y', $last_delivery_date) ?: new DateTime($last_delivery_date);
                                                    } catch (Exception $e) {
                                                        // If date parsing fails, skip this row
                                                        continue;
                                                    }

                                                    // Calculate days to go
                                                    $current_date = new DateTime();

                                                    // Calculate days between current date and last delivery date
                                                    $days_after_delivery = $current_date->diff($last_delivery_date_obj)->days;
                                                    $is_after_last_date = $current_date > $last_delivery_date_obj;

                                                    // Check if current date is within 10 days after the last delivery date
                                                    // $days_until_expiry = 10 - $days_after_delivery;
                                    
                                                    // Update order status if it's more than 10 days after the last delivery date
                                                    // if ($is_after_last_date && $days_after_delivery >= 10) {
                                                    //     $row['order_status'] = 'Expired';
                                                    //     $update_sql = "UPDATE orders SET order_status = 'Expired' WHERE order_id = " . $row['order_id'];
                                                    //     $conn->query($update_sql);
                                                    // }
                                                } else {
                                                    // Log or handle the case where the date range isn't valid
                                                    echo "<!-- Invalid date range for order " . $row['order_id'] . " -->";
                                                    continue; // Skip this row
                                                }
                                            } else {
                                                // If there's no valid range, you can decide what to do. Here we'll skip the row.
                                                echo "<!-- No valid delivery date range for order " . $row['order_id'] . " -->";
                                                continue;
                                            }
                                            // Convert delivery_date format
                                    
                                            $delivery_dates = explode(" - ", $delivery_date_range);

                                            $formatted_delivery_dates = [];
                                            foreach ($delivery_dates as $date) {
                                                $formatted_delivery_dates[] = date('d-M-Y', strtotime($date));
                                            }

                                            $formatted_delivery_date_range = implode(" - ", $formatted_delivery_dates);

                                            $row['delivery_date'] = $formatted_delivery_date_range;
                                            // Format dates
                                            $formatted_order_date = date('d-M-Y', strtotime($row['order_date']));
                                            $formatted_sowing_date = date('d-M-Y', strtotime($row['sowing_date']));
                                            ?>
                                            <tr>
                                                <td style="display: none;"><?= $row['created_date'] ?></td>
                                                <td><?= 'ARV' . $row['order_id'] ?></td>
                                                <td><?= MyDateFormat($row['order_date']) ?></td>
                                                <td><?= $row['item_name'] ?></td>
                                                <td><?= $row['quantity'] ?></td>
                                                <td>
                                                    <?php
                                                    if ($row['customer_name'] == 'Buffer Order') {
                                                        echo '<span class="badge badge-primary mr-1">' . $row['customer_name'] . '</span>';

                                                        // // Check the expiry conditions
                                                        // if ($days_until_expiry > 5 && $days_until_expiry <= 10) {
                                                        //     echo '<span class="badge badge-success urgent-quantity">' . $days_until_expiry . ' Day(s) to Expired</span>';
                                                        // } elseif ($days_until_expiry > 2 && $days_until_expiry <= 4) {
                                                        //     echo '<span class="badge badge-warning urgent-quantity">' . $days_until_expiry . ' Day(s) to Expired</span>';
                                                        // } elseif ($days_until_expiry > 0 && $days_until_expiry <= 2) {
                                                        //     echo '<span class="badge badge-danger urgent-quantity">' . $days_until_expiry . ' Day(s) to Expired</span>';
                                                        // } elseif ($days_until_expiry === 0) {
                                                        //     echo '<span class="badge badge-danger urgent-quantity">Expired</span>';
                                                        // }
                                                    } else {
                                                        echo '<span class="mr-1">' . $row['customer_name'] . '</span>';

                                                        // // Check the expiry conditions for non-buffer orders
                                                        // if ($days_until_expiry > 5 && $days_until_expiry <= 10) {
                                                        //     echo '<span class="badge badge-success urgent-quantity">' . $days_until_expiry . ' Day(s) to Expired</span>';
                                                        // } elseif ($days_until_expiry > 2 && $days_until_expiry <= 4) {
                                                        //     echo '<span class="badge badge-warning urgent-quantity">' . $days_until_expiry . ' Day(s) to Expired</span>';
                                                        // } elseif ($days_until_expiry > 0 && $days_until_expiry <= 2) {
                                                        //     echo '<span class="badge badge-danger urgent-quantity">' . $days_until_expiry . ' Day(s) to Expired</span>';
                                                        // } elseif ($days_until_expiry === 0) {
                                                        //     echo '<span class="badge badge-danger urgent-quantity">Expired</span>';
                                                        // }
                                                    }
                                                    ?>
                                                </td>

                                                <td><?= $row['customer_address'] ?></td>
                                                <td><?= MyDateFormat($row['sowing_date']) ?></td>

                                                <td>
                                                    <select class="form-control form-control-sm order-status-select"
                                                        data-orderid="<?= $row['order_id'] ?>"
                                                        onchange="confirmStatusChange(this)"
                                                        <?= ($row['order_status'] === 'Cancelled') ? 'disabled' : '' ?>>
                                                        <?php if ($_SESSION['unit'] === 'AdminSaleOfficer'): ?>
                                                            <option value="New Order"
                                                                style="background-color: #007bff; color: white;"
                                                                <?= ($row['order_status'] === 'New Order' && $row['is_today_delivered'] != 1) ? 'selected' : '' ?>>New Order
                                                            </option>
                                                            <option value="Processing-S&G"
                                                                style="background-color: #f6de4b; color: black;"
                                                                <?= ($row['order_status'] === 'Processing-S&G' || ($row['order_status'] === 'New Order' && $row['is_today_delivered'] == 1)) ? 'selected' : '' ?>>Processing-S&G
                                                            </option>
                                                            <option value="Processing-G&C"
                                                                style="background-color: #ffa213; color: black;"
                                                                <?= ($row['order_status'] === 'Processing-G&C') ? 'selected' : '' ?>>
                                                                Processing-G&C
                                                            </option>
                                                            <!-- <option value="Processing-S&G" style="background-color: #ffc107; color: black;"
                                                            <?= ($row['order_status'] === 'Processing-S&G' || ($row['order_status'] === 'New Order' && $row['is_today_delivered'] == 1)) ? 'selected' : '' ?>>Inprogress
                                                        </option> -->
                                                            <option value="Dispatched"
                                                                style="background-color: #97E7E5; color: black;"
                                                                <?= ($row['order_status'] === 'Dispatched') ? 'selected' : '' ?>>
                                                                Dispatched
                                                            </option>
                                                            <option value="Delivered"
                                                                style="background-color: #009DD1; color: white;"
                                                                <?= ($row['order_status'] === 'Delivered') ? 'selected' : '' ?>>
                                                                Delivered
                                                            </option>
                                                            <option value="Completed"
                                                                style="background-color: #7ED348; color: white;"
                                                                <?= ($row['order_status'] === 'Completed') ? 'selected' : '' ?>>
                                                                Completed
                                                            </option>
                                                        <?php else: ?>
                                                            <option value="New Order"
                                                                style="background-color: #007bff; color: white;"
                                                                <?= ($row['order_status'] === 'New Order' && $row['is_today_delivered'] != 1) ? 'selected' : '' ?> disabled>New Order
                                                            </option>
                                                            <option value="Processing-S&G"
                                                                style="background-color: #f6de4b; color: black;"
                                                                <?= ($row['order_status'] === 'Processing-S&G' || ($row['order_status'] === 'New Order' && $row['is_today_delivered'] == 1)) ? 'selected' : '' ?> disabled>
                                                                Processing-S&G
                                                            </option>
                                                            <option value="Processing-G&C"
                                                                style="background-color: #ffa213; color: black;"
                                                                <?= ($row['order_status'] === 'Processing-G&C') ? 'selected' : '' ?>>
                                                                Processing-G&C
                                                            </option>
                                                            <!-- <option value="Processing-S&G" style="background-color: #ffc107; color: black;"
                                                            <?= ($row['order_status'] === 'Processing-S&G' || ($row['order_status'] === 'New Order' && $row['is_today_delivered'] == 1)) ? 'selected' : '' ?> disabled>Inprogress
                                                        </option> -->
                                                            <option value="Dispatched"
                                                                style="background-color: #97E7E5; color: black;"
                                                                <?= ($row['order_status'] === 'Dispatched') ? 'selected' : '' ?>
                                                                disabled>Dispatched
                                                            </option>
                                                            <option value="Delivered"
                                                                style="background-color: #009DD1; color: white;"
                                                                <?= ($row['order_status'] === 'Delivered') ? 'selected' : '' ?>
                                                                disabled>Delivered
                                                            </option>
                                                            <option value="Completed"
                                                                style="background-color: #7ED348; color: white;"
                                                                <?= ($row['order_status'] === 'Completed') ? 'selected' : '' ?>>
                                                                Completed
                                                            </option>
                                                        <?php endif; ?>

                                                        <?php if ($_SESSION['unit'] === 'AdminSaleOfficer'): ?>
                                                            <option value="Cancelled"
                                                                style="background-color: #dc3545; color: white;"
                                                                <?= ($row['order_status'] === 'Cancelled') ? 'selected' : '' ?>>
                                                                Cancelled
                                                            </option>
                                                        <?php else: ?>
                                                            <option value="Cancelled"
                                                                style="background-color: #dc3545; color: white;"
                                                                <?= ($row['order_status'] === 'Cancelled') ? 'selected' : '' ?>
                                                                disabled>Cancelled
                                                            </option>

                                                        <?php endif; ?>


                                                    </select>
                                                </td>


                                                <td><?= $row['delivery_date'] ?></td>
                                                <td style="display: none;">
                                                    <?= $row['is_today_delivered'] == '1' && $row['order_status'] === 'New Order' ? 'Processing-S&G' : $row['order_status'] ?>
                                                </td>
                                                <td>
                                                    <!-- View item -->
                                                    <a class="btn btn-primary btn-sm rounded-pill order_details"
                                                        data-toggle="modal" data-target="#order_details_modal"
                                                        data-orderid="<?= $row['order_id'] ?>">
                                                        <i class="fa fa-eye fs-18"></i>
                                                    </a>
                                                    <!-- Edit item -->
                                                    <?php
                                                    if ($row['customer_name'] == 'Buffer Order' && isset($_SESSION['unit']) && $_SESSION['unit'] === 'AdminSaleOfficer') {
                                                        ?>
                                                        <a class="btn btn-info btn-sm rounded-pill"
                                                            href="edit_order.php?id=<?= $row['order_id'] ?>" data-toggle="tooltip"
                                                            data-placement="top" title="Edit">
                                                            <i class="fa fa-pencil fs-18"></i>
                                                        </a>
                                                        <?php
                                                    } else if ($row['customer_name'] == 'Buffer Order' && $row['order_status'] != 'New Order') {
                                                        ?>
                                                            <button class="btn btn-info btn-sm rounded-pill" disabled>
                                                                <i class="fa fa-pencil fs-18"></i>
                                                            </button>

                                                        <?php
                                                    } else if ($row['order_status'] == 'Cancelled') {
                                                        ?>
                                                                <!-- Disable the edit button if the order status is "Cancelled" -->
                                                                <button class="btn btn-secondary btn-sm rounded-pill" disabled>
                                                                    <i class="fa fa-pencil fs-18"></i>
                                                                </button>
                                                        <?php
                                                    } else {
                                                        ?>
                                                                <a class="btn btn-info btn-sm rounded-pill"
                                                                    href="edit_order.php?id=<?= $row['order_id'] ?>" data-toggle="tooltip"
                                                                    data-placement="top" title="Edit">
                                                                    <i class="fa fa-pencil fs-18"></i>
                                                                </a>
                                                        <?php
                                                    }
                                                    ?>
                                                    <?php
                                                    if ($row['order_status'] === 'Delivered') {

                                                        ?>
                                                        <button class="btn btn-danger btn-sm rounded-pill"
                                                            data-orderid="<?= $row['order_id'] ?>" id="returnButton">Return <i
                                                                class="fa fa-arrow-right"></i> </button>

                                                        <?php
                                                    }
                                                    ?>

                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        // No data found message
                                        echo "<tr><td colspan='9'>No data found</td></tr>";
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

<div class="modal fade" id="cancelReasonModal" tabindex="-1" role="dialog" aria-labelledby="cancelReasonModalLabel"
    aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="cancelReasonModalLabel">Cancellation Reason</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="cancel_reason">Please provide a reason for cancellation:</label>
                    <input type="text" class="form-control" name="cancel_reason" id="cancel_reason"
                        placeholder="Enter reason">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveCancellation()">Save</button>
            </div>
        </div>
    </div>
</div>

<!-- Return Process Modal Started  -->
<div class="modal fade" id="returnModal" tabindex="-1" aria-labelledby="returnModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="returnModalLabel">Return Trays for Order</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="returnForm">
                    <input type="hidden" id="orderId" name="order_id">

                    <div class="mb-3">
                        <label for="item_name_for_return" class="form-label">Variety Name</label>
                        <input type="text" class="form-control" id="item_name_for_return" name="item_name_for_return"
                            readonly>
                    </div>

                    <div class="mb-3">
                        <label for="return_date" class="form-label">Return Date</label>
                        <input type="date" class="form-control" id="return_date" name="return_date" required>
                    </div>

                    <div class="mb-3">
                        <label for="return_reason" class="form-label">Return Reason</label>
                        <input type="text" class="form-control" id="return_reason" name="return_reason"
                            placeholder="Enter return reason">
                    </div>

                    <hr>
                    <h6 class="text-primary"><b>Lot-wise Tray Return</b></h6>

                    <div class="table-responsive">
                        <table class="table table-bordered text-center" id="lotReturnTable">
                            <thead class="thead-light">
                                <tr>
                                    <th>Sorting ID</th>
                                    <th>Lot No</th>
                                    <th>Total Sowed Tray</th>
                                    <th>Tray Given</th>
                                    <th>Tray Returned</th>
                                </tr>
                            </thead>
                            <tbody id="lotReturnBody">
                                <tr>
                                    <td colspan="5">Loading...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="text-right mt-3">
                        <strong>Total Return Qty: </strong> <span id="totalReturnDisplay">0</span>
                    </div>

                    <div class="modal-footer d-flex justify-content-center">
                        <button type="submit" class="btn btn-primary">Submit Return</button>
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Return Process Modal Ended  -->


<?php require('models/add_order_model.php'); ?>
<?php require('models/order_details_modal.php'); ?>




<?php require('includes/footer.php'); ?>
<script src="ajax/update_status.js"></script>

<script src="ajax/manage_job.js"></script>
<script src="ajax/delete_item_master.js"></script>
<script>
    function updateSelectColor(selectElement) {
        var selectedOption = selectElement.options[selectElement.selectedIndex];
        selectElement.style.backgroundColor = selectedOption.style.backgroundColor;
        selectElement.style.color = selectedOption.style.color;
    }

    function confirmStatusChange(selectElement) {
        var orderId = selectElement.getAttribute('data-orderid');
        var newStatus = selectElement.value;

        if (newStatus === "Cancelled") {
            // Open Bootstrap modal to capture cancellation reason
            $('#cancelReasonModal').modal('show');

            // Store the order ID and select element for later use
            $('#cancelReasonModal').data('orderId', orderId);
            $('#cancelReasonModal').data('selectElement', selectElement);
        } else {
            Swal.fire({
                title: 'Are you sure?',
                text: "Do you want to change the status to " + newStatus + "?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, change it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    updateOrderStatus(selectElement, orderId, newStatus);
                } else {
                    // Revert the select element to the previous value
                    var previousStatus = $(selectElement).data('previousStatus');
                    $(selectElement).val(previousStatus);
                    updateSelectColor(selectElement);
                }
            });
        }
    }

    function updateOrderStatus(selectElement, orderId, newStatus, cancelReason = null) {
        updateSelectColor(selectElement); // Update the color immediately

        $.ajax({
            url: 'actions/update_order_status.php',
            type: 'POST',
            data: {
                order_id: orderId,
                order_status: newStatus,
                cancel_reason: cancelReason
            },
            success: function (response) {
                console.log(response);
                Swal.fire('Updated!', 'The order status has been updated.', 'success');
            },
            error: function (xhr, status, error) {
                console.error(error);
                Swal.fire('Error!', 'There was an issue updating the order status.', 'error');
            }
        });

        $(selectElement).data('previousStatus', newStatus);
    }


    function saveCancellation() {
        var orderId = $('#cancelReasonModal').data('orderId');
        var selectElement = $('#cancelReasonModal').data('selectElement');
        var cancelReason = $('#cancel_reason').val();

        if (cancelReason.trim() === "") {
            Swal.fire('Error!', 'Cancellation reason cannot be empty.', 'error');
            return;
        }

        updateOrderStatus(selectElement, orderId, 'Cancelled', cancelReason);
        $('#cancelReasonModal').modal('hide');
    }

    // Initialize color on page load for existing selections
    document.querySelectorAll('.order-status-select').forEach(function (selectElement) {
        updateSelectColor(selectElement);
        $(selectElement).data('previousStatus', selectElement.value);
    });



    $(document).ready(function () {

        $('#example1_wrapper').find('.col-md-6:first-child').append(`
    <div class="" role="group" aria-label="Basic example">
        <button type="button" id="filterNewOrder" value="New Order" class="btn btn-sm" style="background-color: #007bff; color: white;">New Order</button>
        <button type="button" id="filterSG" value="Processing-S&G" class="btn btn-sm" style="background-color: #f6de4b; color: black;">Processing-S&G</button>
        <button type="button" id="filterGC" value="Processing-G&C" class="btn btn-sm" style="background-color: #ffa213; color: black;">Processing-G&C</button>
        <button type="button" id="filterDispatched" value="Dispatched" class="btn btn-sm" style="background-color: #97E7E5; color: black;">Dispatched</button>
        <button type="button" id="filterDelivered" value="Delivered" class="btn btn-sm" style="background-color: #009DD1; color: white;">Delivered</button>
        <button type="button" id="filterCancelled" value="Cancelled" class="btn btn-sm" style="background-color: #dc3545; color: white;">Cancelled</button>
        <button type="button" id="filterBufferOrder" value="Buffer Order" class="btn btn-sm btn-light">Buffer Order</button>
        <button type="button" id="filterAll" value="All" class="btn btn-sm btn-secondary">All</button>
    </div>
`);




        // Initialize Select2 within the modal
        $('#name').select2({
            dropdownParent: $('#add_order_model')
        });
        $('#item_name').select2({
            dropdownParent: $('#add_order_model')
        });


        // Event listener for when a customer name is selected
        $('#name').on('change', function () {
            var customerId = $(this).find('option:selected').data('id');
            var mobileInput = $('#mobile');
            var addressTextarea = $('#address');

            if (customerId) {
                // AJAX call to fetch customer details based on the selected customer ID
                $.ajax({
                    url: 'actions/get_customer_details.php',
                    type: 'GET',
                    data: {
                        id: customerId
                    },
                    dataType: 'json',
                    success: function (response) {
                        // Update mobile and address fields
                        mobileInput.val(response.customer_mobile);
                        addressTextarea.val(response.customer_village + ', ' + response.customer_taluka + ', ' + response.customer_district);
                    },
                    error: function (xhr, status, error) {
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

    $(document).ready(function () {

        $('#reservation').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });
        $('#reservation_to_store').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });
        $('#DeliveryDateForTakingFromBUffer').daterangepicker({
            locale: {
                format: 'YYYY-MM-DD'
            }
        });


    });


    $(document).ready(function () {
        $(document).on('click', '.order_details', function () {
            var order_id = $(this).data('orderid');
            // Set order_id attribute for Generate Invoice button
            $('.generate_invoice').attr('data-orderid', order_id);
            console.log('order_id', order_id);

            // Perform AJAX request to fetch order details
            $.ajax({
                type: "POST",
                url: "actions/fetch_order_details.php",
                data: {
                    order_id: order_id
                },
                dataType: 'json',
                success: function (response) {
                    console.log('response 222', response.UTRNo);

                    // Define badge class based on order status
                    var badgeClass = '';
                    var badgeStyle = ''; // Variable to hold inline styles for custom colors
                    // Override order status if is_today_delivered is 1 and order_status is 'New Order'

                    if (response.is_today_delivered == 1 && response.order_status == 'New Order') {
                        response.order_status = 'Processing-S&G';
                    }
                    // if (response.order_status == 'Processing-S&G' || response.order_status == 'Processing-G&C') {
                    //     response.order_status = 'Inprogress';
                    // }

                    switch (response.order_status) {
                        case 'New Order':
                            badgeClass = 'badge-primary';
                            break;
                        case 'Processing-S&G':
                            badgeStyle = 'background-color: #f6de4b; color: black;';
                            break;
                        case 'Processing-G&C':
                            badgeStyle = 'background-color: #ffa213; color: black;';
                            break;
                        case 'Billed':
                            badgeClass = 'badge-info';
                            break;
                        case 'Dispatched':
                            badgeStyle = 'background-color: #97E7E5; color: black;'; // Inline style
                            break;
                        case 'Delivered':
                            badgeStyle = 'background-color: #009DD1; color: white;'; // Inline style
                            break;
                        case 'Completed':
                            // badgeClass = 'badge-completed'; // Custom class for light green color
                            badgeStyle = 'background-color: #7ED348; color: white;'; // Inline style
                            break;
                        case 'Cancelled':
                            badgeClass = 'badge-danger';
                            break;
                        default:
                            badgeClass = 'badge-light';
                            break;
                    }

                    // Update order details in the modal
                    $('.order_id').text(response.order_id);
                    $('.transport_charges').text(response.transport_charges);
                    $('.order_date').text(response.order_date);
                    $('.customer_name').text(response.customer_name);
                    $('.customer_mobile').text(response.customer_mobile);
                    $('.order_status').html('<span class="badge ' + badgeClass + '" style="' + badgeStyle + '">' + response.order_status + '</span>');
                    $('.customer_address').text(response.customer_address);
                    $('.imName').text(response.category_name);
                    $('.category_name').text(response.item_name);
                    $('.qty').text(response.quantity);
                    $('.del_date').text(response.delivery_date);
                    $('.adv_amnt').text(response.advance_payment + ' (' + response.payment_mode + ')');
                    $('.price').text(response.price);
                    $('.total_amount').text(response.total_amount);
                    $('.balance').text(response.balance);
                    // $('.delivery_mode').text(response.delivery_mode);
                    $('.delivery_mode').text(function () {
                        if (response.delivery_mode === 'With Delivery') {
                            return 'जागेवर'; // Display जागेवर if With Delivery
                        } else if (response.delivery_mode === 'Without Delivery') {
                            return 'पोहो'; // Display पोहोच if Without Delivery
                        } else {
                            return response.delivery_mode; // Fallback in case any other value is received
                        }
                    });

                    $('.payment_mode').text(response.payment_mode);

                    // Show or hide Cancel Reason based on its presence in the response
                    if (response.cancel_reason) {
                        $('#reason').text(response.cancel_reason).show();
                        $('#cancelReasonLabel').show();
                    } else {
                        $('#reason').text('').hide();
                        $('#cancelReasonLabel').hide();
                    }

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
                error: function (jqXHR, textStatus, errorThrown) {
                    // Handle error if needed
                    console.error("AJAX Error: " + textStatus, errorThrown);
                }
            });
        });


        // Generate Invoice button click event
        $('.generate_invoice').click(function (e) {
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
            url: 'actions/fetch_items.php', // Replace with the URL of your PHP script to fetch items
            type: 'POST',
            data: {
                category_id: categoryId
            },
            dataType: 'json',
            success: function (response) {
                $('#item_name').empty(); // Clear previous options
                console.log('response', response);

                if (response && response.length > 0) {
                    response.forEach(function (item) {
                        $('#item_name').append('<option value="' + item.item_id + '">' + item.item_name + '</option>');
                    });
                } else {
                    $('#item_name').append('<option value="" disabled>No Items Found</option>');
                }
            },
            error: function (xhr, status, error) {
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
    $(document).ready(function () {
        var table = $('#example1').DataTable();

        // Attach click events for each filter button
        $('#filterNewOrder').on('click', function () {
            var status = $(this).val();


            table.column(10).search(status).draw();
        });

        $('#filterSG').on('click', function () {
            var status = $(this).val();
            console.log('status', status);
            table.column(10).search(status).draw();
        });
        $('#filterGC').on('click', function () {
            var status = $(this).val();
            table.column(10).search(status).draw();
        });

        $('#filterDispatched').on('click', function () {
            var status = $(this).val();

            table.column(10).search(status).draw();
        });

        $('#filterDelivered').on('click', function () {
            var status = $(this).val();


            table.column(10).search(status).draw();
        });
        $('#filterBufferOrder').on('click', function () {
            var status = $(this).val();
            table.column(5).search(status).draw();
        });
        $('#filterCancelled').on('click', function () {
            var status = $(this).val();
            table.column(10).search(status).draw();
        });

        // $('#filterCompleted').on('click', function() {
        //     var status = $(this).val();
        //     console.log('status', status);
        //     table.column(10).search(status).draw();
        // });

        // Reset all filters when "All" button is clicked
        $('#filterAll').on('click', function () {
            table.search('').columns().search('').draw();
        });
    });
</script>

<script>
    // jQuery to handle button click and open the modal
    $(document).on('click', '#returnButton', function () {
        var orderId = $(this).data('orderid');
        console.log('orderId', orderId);

        fetchOrderDetails(orderId);
    });
    function fetchOrderDetails(orderId) {
        $.ajax({
            url: 'actions/fetch_order_details.php',
            type: 'POST',
            dataType: 'json',
            data: { order_id: orderId },
            success: function (response) {
                $('#orderId').val(response.order_id);
                $('#item_name_for_return').val(response.item_name);
                $('#return_date').val(new Date().toISOString().split('T')[0]);
                $('#returnModal').modal('show');

                // Fetch lot-level details separately
                fetchLotDetails(orderId);
            },
            error: function (xhr, status, error) {
                alert('Error fetching order details.');
                console.error(error);
            }
        });
    }

    function fetchLotDetails(orderId) {
        $.ajax({
            url: 'actions/return/fetch_order_lots.php',
            type: 'POST',
            dataType: 'json',
            data: { order_id: orderId },
            success: function (data) {
                let html = '';
                if (data.length > 0) {
                    data.forEach(lot => {
                        html += `
            <tr>
              <td>${lot.sorting_id}<input type="hidden" name="sorting_ids[]" value="${lot.sorting_id}"></td>
              <td>${lot.lot_no}<input type="hidden" name="lot_nos[]" value="${lot.lot_no}"></td>
              <td>${lot.total_sowed}</td>
              <td>${lot.tray_given}</td>
              <td>
                <input type="number" 
                       class="form-control lot-return-input" 
                       name="lot_return_qty[]" 
                       min="0" 
                       max="${lot.tray_given}" 
                       data-max="${lot.tray_given}" 
                       placeholder="0">
              </td>
            </tr>`;
                    });
                } else {
                    html = `<tr><td colspan="5">No lot mapping found for this order.</td></tr>`;
                }
                $('#lotReturnBody').html(html);
            },
            error: function (xhr, status, error) {
                console.error('Error fetching lot details:', error);
                $('#lotReturnBody').html('<tr><td colspan="5">Error loading lot details.</td></tr>');
            }
        });
    }

    function fetchOrderDetailsOld(orderId) {
        // Use AJAX to fetch order details
        $.ajax({
            url: 'actions/fetch_order_details.php',
            type: 'POST',
            dataType: 'json',
            data: {
                order_id: orderId
            },
            success: function (response) {
                // if (response.success) {
                // Set order ID and order quantity in the modal
                $('#orderId').val(response.order_id);
                $('#item_name_for_return').val(response.item_name);
                $('#total_amount').val(response.total_amount);
                $('#paid_amount').val(response.advance_payment);
                $('#balance_amount').val(response.balance);
                $('#orderQty').val(response.quantity);
                // Open the modal
                $('#returnModal').modal('show');
                // } else {
                //     alert('Failed to fetch order details.');
                // }
            },
            error: function (xhr, status, error) {
                console.error('Error fetching order details:', error);
                alert('Error fetching order details.');
            }
        });
    }

    // Update total return count dynamically
$(document).on('input', '.lot-return-input', function() {
  let total = 0;
  $('.lot-return-input').each(function() {
    let val = parseInt($(this).val()) || 0;
    let max = parseInt($(this).data('max'));
    if (val > max) {
      alert('Returned trays cannot exceed given trays.');
      $(this).val(max);
      val = max;
    }
    total += val;
  });
  $('#totalReturnDisplay').text(total);
});
    // Handle form submission to process the return
    $('#returnForm').on('submit', function(event) {
  event.preventDefault();

  let formData = $(this).serializeArray();
  let totalReturn = parseInt($('#totalReturnDisplay').text()) || 0;

  if (totalReturn <= 0) {
    alert('Please enter at least one valid return quantity.');
    return;
  }

  $.ajax({
    url: 'actions/process_return.php',
    type: 'POST',
    dataType: 'json',
    data: formData,
    success: function(data) {
      if (data.success) {
        alert('Return processed successfully!');
        $('#returnModal').modal('hide');
        location.reload();
      } else {
        alert(data.message || 'Failed to process return.');
      }
    },
    error: function(xhr, status, error) {
      alert('Error processing return.');
      console.error(error);
    }
  });
});

</script>


<script>
    $(document).ready(function () {
        // Check if the switch is toggled
        $('#delivery-date-toggle').change(function () {
            if ($(this).is(':checked')) {
                // Disable the sowing date input and enable the delivery date input
                $('#sowing_date').prop('disabled', true);
                $('#reservation').css('display', 'none');
                $('#DeliveryDateForTakingFromBUffer').css('display', 'block'); // Enable the delivery date input
            } else {
                // If the switch is OFF, reverse the actions
                $('#sowing_date').prop('disabled', false); // Enable the sowing date input
                $('#DeliveryDateForTakingFromBUffer').css('display', 'none'); // Enable the delivery date input
                $('#reservation').css('display', 'block');
                $('#reservation').prop('disabled', true); // Disable the delivery date input
            }
        });
    });
</script>

<script>
    // Disable the submit button once it's clicked
    document.getElementById('submitBtn').addEventListener('click', function (event) {
        var submitBtn = document.getElementById('submitBtn');

        // Disable the button to prevent multiple clicks
        submitBtn.disabled = true;

        // Change the button text to indicate submission
        submitBtn.innerHTML = 'Submitting...'; // You can change the text as you like

        // Now, submit the form manually
        var form = submitBtn.closest('form'); // Find the closest form element
        form.submit(); // Submit the form programmatically
    });
</script>