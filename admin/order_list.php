<?php
$current_page = "Billing";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<style>
    
    /* Toggle Switch Container */
    .switch {
        position: relative;
        display: inline-block;
        width: 34px;
        height: 20px;
    }

    /* Hide default checkbox */
    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    /* Slider */
    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: .4s;
        border-radius: 20px;
    }

    .slider:before {
        position: absolute;
        content: "";
        height: 12px;
        width: 12px;
        border-radius: 50%;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: .4s;
    }

    /* Checked slider */
    input:checked + .slider {
        background-color: #4CAF50; /* Green color when checked */
    }

    input:checked + .slider:before {
        transform: translateX(14px);
    }

    /* Rounded slider */
    .slider.round {
        border-radius: 34px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
    

    .highlighted-row {
        background-color: #d4edda;
        transition: background-color 0.5s ease, opacity 0.5s ease;
        opacity: 1;
    }

    .fade-out {
        opacity: 1.5;
        /* Adjust this as needed */
    }
</style>


<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Billing</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Billing</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <form id="filterForm" method="GET" action="">
                            <div class="row mb-3 align-items-center">
                                <div class="col-md-3">
                                    <label for="customer_name">Party Name</label>
                                    <select name="customer_name" id="customer_name" class="form-control select2">
                                        <?php
                                        $sql_for_customers_names = "SELECT customer_name, customer_id, customer_mobile FROM customers";
                                        $result_for_customer_names = $conn->query($sql_for_customers_names);

                                        if ($result_for_customer_names->num_rows > 0) {
                                            echo '<option value="">Select Party Name</option>';
                                            while ($row_for_customer_names = $result_for_customer_names->fetch_assoc()) {
                                                $selected = (isset($_GET['customer_name']) && $_GET['customer_name'] == $row_for_customer_names['customer_name']) ? 'selected' : '';
                                                echo '<option value="' . $row_for_customer_names['customer_name'] . '" ' . $selected . '>' . $row_for_customer_names['customer_id'] . ' - ' . $row_for_customer_names['customer_name'] . ' ' .$row_for_customer_names['customer_mobile'] . '</option>';
                                            }
                                        } else {
                                            echo '<option value="">No customers available</option>';
                                        }
                                        ?>
                                    </select>
                                </div>

                                <!-- <div class="col-md-3">
                                    <label for="customer_mobile">Mobile Number</label>
                                    <select name="customer_mobile" id="customer_mobile" class="form-control select2">
                                        <?php
                                        $sql_for_customers_mobile = "SELECT customer_mobile, customer_id FROM customers";
                                        $result_for_customer_mobile = $conn->query($sql_for_customers_mobile);

                                        if ($result_for_customer_mobile->num_rows > 0) {
                                            echo '<option value="">Select Party Mobile Number</option>';
                                            while ($row_for_customer_mobile = $result_for_customer_mobile->fetch_assoc()) {
                                                $selected = (isset($_GET['customer_mobile']) && $_GET['customer_mobile'] == $row_for_customer_mobile['customer_mobile']) ? 'selected' : '';
                                                echo '<option value="' . $row_for_customer_mobile['customer_mobile'] . '" ' . $selected . '>' . $row_for_customer_mobile['customer_mobile'] . '</option>';
                                            }
                                        } else {
                                            echo '<option value="">No customers available</option>';
                                        }
                                        ?>
                                    </select>
                                </div> -->

                                <div class="col-md-3" style="margin-top: 30px;">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-secondary btn-block" style="width: 130px;">Apply Filter</button>
                                        </div>
                                        <!-- <div class="col-md-4">
                                            <button id="printButton" class="btn btn-primary btn-block" style="width: 130px; background-color: #17a2b8 !important;">Print Report</button>
                                        </div> -->
                                        <div class="col-md-4">
                                            <a href="order_list.php"><button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 130px;">Clear</button></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>

                    </div>

                </div>
                <!-- /.card-body -->
            </div>
        </div>
    </div>
    <!-- curve-card -->
    <form id="invoiceForm" method="POST" action="actions/sale/save_selected_orders.php">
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

                                    <div class="col-md-2">
                                        <button type="submit" class="btn btn-md add-button curve-card float-right">
                                            <i class="fa fa-print" aria-hidden="true"></i> Generate Bill Statement
                                        </button>
                                    </div>


                                </div>
                            </div>
                            <!-- /.card-header -->
                            <div class="card-body table-responsive">
                                <table class="table nowrap" id="example1">
                                    <thead>
                                        <tr>
                                            <th style="display: none;">Created Data</th>
                                            <th>Order ID</th>
                                            <th>Order Date</th>
                                            <th>Variety Name</th>
                                            <th>Order Qty</th>
                                            <th>Customer Name</th>
                                            <th>Customer Mobile</th>
                                            <th>Customer Address</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        // Get the filter values from the form
                                        $customer_name = isset($_GET['customer_name']) ? $_GET['customer_name'] : '';
                                        $customer_mobile = isset($_GET['customer_mobile']) ? $_GET['customer_mobile'] : '';

                                        // Initialize the base SQL query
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
                                        o.order_status = 'Delivered' AND o.customer_name != 'Buffer Order'";
                                        // o.order_status = 'Completed' AND o.customer_name != 'Buffer Order'";

                                        // Add conditions based on the provided filter values
                                        if (!empty($customer_name)) {
                                            $sql .= " AND o.customer_name = '$customer_name'";
                                        } elseif (!empty($customer_mobile)) {
                                            $sql .= " AND o.customer_mobile = '$customer_mobile'";
                                        }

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
                                                    <td><?= $row['customer_mobile'] ?></td>
                                                    <td><?= $row['customer_address'] ?></td>
                                                    <td><span class="badge" style="background-color : #009DD1; color: white;"><?= $row['order_status'] ?></span></td>
                                                    <td>
                                                        <div class="form-check">
                                                            <label class="switch" title="Create Pre Bill">
                                                                <input class="form-check-input order-toggle"  type="checkbox" name="order_ids[]" value="<?= $row['order_id'] ?>" data-customer="<?= $row['customer_name'] ?>">
                                                                <span class="slider round"></span>
                                                            </label>
                                                        </div>

                                                    </td>

                                                </tr>
                                        <?php
                                            }
                                        } else {
                                            // No data found message
                                            echo "<tr><td colspan='10'>No data found</td></tr>";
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
    </form>
</div>





<?php require('includes/footer.php'); ?>

<script>
    $(document).ready(function() {
        $('#customer_name').select2({
            placeholder: "Select Party Name", // Optional: You can set a placeholder
            allowClear: true // Optional: Allows the user to clear the selection
        });
        $('#customer_mobile').select2({
            placeholder: "Select Party Mobile Number", // Optional: You can set a placeholder
            allowClear: true // Optional: Allows the user to clear the selection
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Initialize Select2 for both dropdowns
        $('#customer_name, #customer_mobile').select2();

        // Disable the other dropdown when one is selected
        $('#customer_name').on('change', function() {
            if ($(this).val()) {
                $('#customer_mobile').prop('disabled', true).val(null).trigger('change'); // Disable and clear selection
            } else {
                $('#customer_mobile').prop('disabled', false); // Enable
            }
        });

        $('#customer_mobile').on('change', function() {
            if ($(this).val()) {
                $('#customer_name').prop('disabled', true).val(null).trigger('change'); // Disable and clear selection
            } else {
                $('#customer_name').prop('disabled', false); // Enable
            }
        });
    });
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
      $(document).ready(function() {
        // Event listener for toggle switch change
        $('.order-toggle').on('change', function() {
            // Find the parent row
            var $row = $(this).closest('tr');

            // Check if the toggle switch is checked
            if ($(this).is(':checked')) {
                $row.addClass('highlighted-row');
            } else {
                $row.removeClass('highlighted-row');
            }
        });
    });
    document.getElementById('invoiceForm').addEventListener('submit', function(event) {

        // Get all checked checkboxes
        const checkedBoxes = document.querySelectorAll('.order-toggle:checked');



        // If no checkboxes are selected
        if (checkedBoxes.length === 0) {
            event.preventDefault(); // Prevent form submission

            Swal.fire({
                title: "No Selection",
                text: "Please select the orders you want to print.",
                icon: "warning",
                button: "OK",
            });

            return false; // Stop further processing
        }



        if (checkedBoxes.length > 0) {
            // Store the first customer name to compare with others
            const firstCustomer = checkedBoxes[0].getAttribute('data-customer');

            // Loop through all checked checkboxes to validate customer name
            for (let i = 1; i < checkedBoxes.length; i++) {
                const currentCustomer = checkedBoxes[i].getAttribute('data-customer');

                // If a different customer is found, prevent form submission and show alert
                if (currentCustomer !== firstCustomer) {
                    event.preventDefault(); // Prevent form submission

                    // Show SweetAlert error message
                    Swal.fire({
                        title: "Invalid Selection",
                        text: "You cannot print invoices for different customers at the same time.",
                        icon: "error",
                        confirmButtonText: "OK"
                    });

                    return; // Stop further processing
                }
            }
        }
    });
</script>