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
    input:checked+.slider {
        background-color: #4CAF50;
        /* Green color when checked */
    }

    input:checked+.slider:before {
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
                                <div class="col-12 col-md-3">
                                    <label for="customer_name">Party Name</label>
                                    <select name="customer_name" id="customer_name" class="form-control select2">
                                        <?php
                                        $sql_for_customers_names = "SELECT customer_name, customer_id, customer_mobile FROM customers";
                                        $result_for_customer_names = $conn->query($sql_for_customers_names);

                                        if ($result_for_customer_names->num_rows > 0) {
                                            echo '<option value="">Select Party Name</option>';
                                            while ($row_for_customer_names = $result_for_customer_names->fetch_assoc()) {
                                                $selected = (isset($_GET['customer_name']) && $_GET['customer_name'] == $row_for_customer_names['customer_name']) ? 'selected' : '';
                                                echo '<option value="' . $row_for_customer_names['customer_name'] . '" ' . $selected . '>' . $row_for_customer_names['customer_id'] . ' - ' . $row_for_customer_names['customer_name'] . ' ' . $row_for_customer_names['customer_mobile'] . '</option>';
                                            }
                                        } else {
                                            echo '<option value="">No customers available</option>';
                                        }
                                        ?>
                                    </select>
                                </div>

                                <div class="col-12 col-md-3 mt-4">
                                    <div class="row">
                                        <div class="col-6">
                                            <button type="submit" class="btn btn-secondary btn-block" style="width: 100%;">Apply Filter</button>
                                        </div>
                                        <div class="col-6">
                                            <a href="order_list.php">
                                                <button type="button" id="clearButton" class="btn btn-danger btn-block" style="width: 100%;">Clear</button>
                                            </a>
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
    <form id="invoiceForm" method="POST" action="actions/save_selected_orders.php">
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

                            <div class="card-body table-responsive">
                                <table class="table table-sm nowrap" id="prebillTable">
                                    <thead>
                                        <tr>
                                            <th style="display: none;">Created Date</th>
                                            <th>Order ID</th>
                                            <th>Order Date</th>
                                            <th>Customer Name</th>
                                            <th>Variety Name</th>
                                            <th>Order Qty</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                            <th>Customer Mobile</th>
                                            <th>Customer Address</th>
                                            <th>Lot Assigned</th>
                                            <th>Dispatch Date</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        <!-- Data loaded via server-side -->
                                    </tbody>
                                </table>
                            </div>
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

        var table = $('#prebillTable').DataTable({
            "processing": true,
            "serverSide": true,
            "pageLength": 100,

            "ajax": {
                "url": "actions/fetch_orders_server.php",
                "type": "POST",
                "data": function(d) {
                    d.customer_name = $('#customer_name').val();
                    d.customer_mobile = $('#customer_mobile').val();
                }
            },

            responsive: {
                details: true // IMPORTANT for + icon expansion
            },

            columnDefs: [{
                    "targets": 0,
                    "visible": false
                }, // Created Date (always hidden)
            ],


            columns: [{
                    data: "created_date",
                    visible: false
                }, // hidden completely

                {
                    data: "order_id",
                    render: d => 'ARV' + d
                }, // show

                {
                    data: "order_date"
                }, // show
                {
                    data: "customer_name"
                }, // show
                {
                    data: "item_name"
                }, // show
                {
                    data: "quantity"
                }, // show

                { // Status
                    data: "order_status",
                    render: d => `<span class="badge" style="background-color:#009DD1;color:white;">${d}</span>`
                },

                { // Action
                    data: "order_id",
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return `
                    <div class="form-check">
                        <label class="switch" title="Create Pre Bill">
                            <input class="form-check-input order-toggle" type="checkbox"
                                   name="order_ids[]" value="${data}"
                                   data-customer="${row.customer_name}">
                            <span class="slider round"></span>
                        </label>
                    </div>`;
                    }
                },

                 {
                    data: "customer_mobile",
                    className: "none"
                }, // hidden into +
                {
                    data: "customer_address",
                    className: "none"
                } // hidden into +
                ,// Columns visible only after clicking + icon
                {
                    data: null,
                    className: "none", // IMPORTANT → hides but shows in + view
                    render: d => `
                <span>${d.lot_numbers || '('}</span>
                <span">From ${d.unit || ')'}</span>
            `
                },
                {
                    data: "ready_to_dispatch_date",
                    className: "none"
                }, // hidden into +
            ],
            order: [
                [0, "desc"]
            ],
            lengthMenu: [
                [10, 25, 50],
                [10, 25, 50]
            ]
        });

        // Filter on dropdown change
        $('#customer_name, #customer_mobile').change(function() {
            table.draw();
        });

        // Toggle switch row highlighting
        $('#prebillTable').on('change', '.order-toggle', function() {
            var $row = $(this).closest('tr');
            if ($(this).is(':checked')) {
                $row.addClass('highlighted-row');
            } else {
                $row.removeClass('highlighted-row');
            }
        });

        // Customer name / mobile select2 & disable logic
        $('#customer_name').on('change', function() {
            if ($(this).val()) {
                $('#customer_mobile').prop('disabled', true).val(null).trigger('change');
            } else {
                $('#customer_mobile').prop('disabled', false);
            }
        });

        $('#customer_mobile').on('change', function() {
            if ($(this).val()) {
                $('#customer_name').prop('disabled', true).val(null).trigger('change');
            } else {
                $('#customer_name').prop('disabled', false);
            }
        });

        // Form submission validation
        document.getElementById('invoiceForm').addEventListener('submit', function(event) {
            const checkedBoxes = document.querySelectorAll('.order-toggle:checked');
            if (checkedBoxes.length === 0) {
                event.preventDefault();
                Swal.fire("No Selection", "Please select the orders you want to print.", "warning");
                return false;
            }
            if (checkedBoxes.length > 0) {
                const firstCustomer = checkedBoxes[0].getAttribute('data-customer');
                for (let i = 1; i < checkedBoxes.length; i++) {
                    if (checkedBoxes[i].getAttribute('data-customer') !== firstCustomer) {
                        event.preventDefault();
                        Swal.fire("Invalid Selection", "You cannot print invoices for different customers at the same time.", "error");
                        return;
                    }
                }
            }
        });
    });
</script>