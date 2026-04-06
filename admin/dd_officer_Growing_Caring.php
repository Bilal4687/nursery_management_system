<?php
$current_page = "Growing & Caring";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');

?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Growing & Caring</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Growing & Caring</li>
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
                        <!-- <div class="card-header">
                            <div class="row justify-content-between">
                                <div class="col-md-4">

                                </div>
                                <div class="col-md-1">
                                    <button type="button" data-toggle="tooltip" data-placement="top" title="Add New Order" class="btn btn-md add-button  add-project-btn curve-card"><i class="fa fa-plus" aria-hidden="true"></i>
                                        Add New</button>
                                </div>
                            </div>
                        </div> -->
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table   nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Sowing Date</th>
                                        <th>Seed </th>
                                        <th>Seed Variety</th>
                                        <th>Producation Qty</th>
                                        <th>Batch No/Lot No</th>
                                        <th>Delivery </th>
                                        <th> Date Of Movement Crop </th>
                                        <!-- <th> Transfered To Shed Section </th>
                                        <th> Qty.moved on Bed </th>
                                        <th> Worker's Name </th> -->
                                        <th>Batch Status</th>

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td>2023-12-10</td>
                                        <td>XYZ Seed </td>
                                        <td>XYZ Variety </td>
                                        <td>100</td>
                                        <td>8220</td>
                                        <td>2023-12-10 TO 2023-12-15</td>
                                        <td><span class="text-danger">Not Updated</span></td>
                                        <!-- <td><span class="text-danger">Not Updated</span></td>
                                        <td><span class="text-danger">Not Updated</span></td>
                                        <td><span class="text-danger">Not Updated</span></td> -->

                                        <td><strong>Germinating</strong></td>




                                        <td>
                                            <a class="btn btn-primary btn-sm rounded-pill growing_details" href="#" data-toggle="tooltip" data-placement="top" title="Show">
                                                <i class="fa fa-eye fs-18"></i>
                                            </a>
                                            <a class="btn btn-info btn-sm rounded-pill" href="dd_officer_edit_growing.php?id=1" data-toggle="tooltip" data-placement="top" title="Edit">
                                                <i class="fa fa-pencil fs-18"></i>
                                            </a>
                                            <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="1" data-toggle="tooltip" data-placement="top" title="Delete">
                                                <i class="fa fa-trash fs-18"></i>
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
<script src="ajax/dd_officer/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require_once('models/dd_officer/add_sowing_modal.php')  ?>
<?php require_once('models/dd_officer/growing_details_model.php')  ?>
<script src="ajax/dd_officer/manage_job.js"></script>

<script src="ajax/dd_officer/delete_job.js"></script>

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

<script>
    $(document).on('change', '.confirn_status', function(e) {
        // Get the record ID from the data-id attribute
        const recordId = $(this).data('id');

        // Check if the checkbox is checked
        if ($(this).prop('checked')) {
            // Show a SweetAlert confirmation
            Swal.fire({
                title: 'Are you sure?',
                text: "To Move Selected Bath/Lot to Next Level!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, confirm it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // User confirmed, perform the action
                    confirmRecord(recordId);
                } else {
                    // Uncheck the checkbox if the user cancels
                    $(this).prop('checked', false);
                }
            });
        }
    });

    // Function to handle the confirmation action
    function confirmRecord(recordId) {
        // Perform the action here
        // For example, update the status in the database
        console.log('Record confirmed with ID:', recordId);
    }


    //model for task get project id
    $(document).ready(function() {
        // Listen for click event on the "Add Task" button
        $('.growing_details').click(function() {

            // Open the modal
            $('.growing_details_model').modal('show');
        });
    });
</script>