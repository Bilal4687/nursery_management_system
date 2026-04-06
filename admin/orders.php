<?php
$current_page = "Orders";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Orders</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Orders</li>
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
                                </div>
                                <div class="col-md-1">
                                    <button type="button" data-toggle="tooltip" data-placement="top" title="Add New Order" class="btn btn-md add-button  add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                        Add Order</button>
                                </div>
                            </div>
                        </div>

                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table   nowrap" id="example1">
                                <!-- <table id="" class="table table-bordered table-striped text-center "> -->
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Order ID</th>
                                        <th>Order Date & Time</th>
                                        <th>Customer Name</th>
                                        <th>Mobile No</th>
                                        <th>Customer Address</th>
                                        <th>Order Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>20580</td>
                                        <td>2023-12-11 19:01 PM</td>
                                        <td> Suraj Pawar</td>
                                        <td>9999999999</td>
                                        <td> Lorem ipsum, dolor sit amet consectetur adipisicing elit,non rem blanditiis.</td>
                                        <td><span class="badge badge-primary">New Order</span></td>


                                        <td>
                                            <a class="btn btn-primary btn-sm rounded-pill order_details" href="#" data-toggle="tooltip" data-placement="top" title="Show">
                                                <i class="fa fa-eye fs-18"></i>
                                            </a>
                                            <a class="btn btn-info btn-sm rounded-pill" href="billing_edit_order.php?id=1" data-toggle="tooltip" data-placement="top" title="Edit">
                                                <i class="fa fa-pencil fs-18"></i>
                                            </a>
                                            <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="1" data-toggle="tooltip" data-placement="top" title="Delete">
                                                <i class="fa fa-trash fs-18"></i>
                                            </a>
                                            <a class="btn btn-success btn-sm rounded-pill" href="#" onclick="window.print()" data-toggle="tooltip" data-placement="top" title="Print">
                                                <i class="fa fa-print fs-18"></i>
                                            </a>
                                        </td>

                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td>20581</td>
                                        <td>2023-12-11 20:00 PM</td>
                                        <td> Suraj Pawar</td>
                                        <td>9999999999</td>
                                        <td> Lorem ipsum, dolor sit amet consectetur adipisicing elit,non rem blanditiis.</td>
                                        <td><span class="badge badge-warning">Inprogress</span></td>



                                        <td>
                                            <a class="btn btn-primary btn-sm rounded-pill order_details" href="#" data-toggle="tooltip" data-placement="top" title="Show">
                                                <i class="fa fa-eye fs-18"></i>
                                            </a>
                                            <a class="btn btn-info btn-sm rounded-pill" href="billing_edit_order.php?id=1" data-toggle="tooltip" data-placement="top" title="Edit">
                                                <i class="fa fa-pencil fs-18"></i>
                                            </a>
                                            <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="1" data-toggle="tooltip" data-placement="top" title="Delete">
                                                <i class="fa fa-trash fs-18"></i>
                                            </a>
                                            <a class="btn btn-success btn-sm rounded-pill" href="#" onclick="window.print()" data-toggle="tooltip" data-placement="top" title="Print">
                                                <i class="fa fa-print fs-18"></i>
                                            </a>
                                        </td>
                                    </tr>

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
<script src="ajax/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require_once('models/billing/add_order_modal.php')  ?>
<?php require_once('models/billing/order_details_modal.php')  ?>

<script src="ajax/manage_job.js"></script>
<script src="ajax/delete_job.js"></script>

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
    $(document).ready(function() {
        // Listen for click event on the "Add Task" button
        $('.order_details').click(function() {

            // Open the modal
            $('.order_details_modal').modal('show');
        });
    });
</script>