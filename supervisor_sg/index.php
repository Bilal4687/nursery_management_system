
<?php $current_page = "Supervisor SG Dashboard"; // Set the current page title
require('includes/header.php'); ?>
<!-- Preloader -->
<!--<div class="preloader flex-column justify-content-center align-items-center">
    <img class="animation__shake" src="../assets/uploads/logos/<?= !empty(APP_LOGO_PATH) ? APP_LOGO_PATH : "logo-placeholder.png" ?>" alt="App logo" width="360">
</div>-->
<!-- Navbar -->
<?php require('includes/navbar.php');  ?>
<!-- /.navbar -->
<!-- Main Sidebar Container -->
<?php require('includes/sidebar.php');  ?>
<!-- /.sidebar -->

<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2 ">
                <div class="col-sm-12">
                    <h1 class="m-0"><?= $current_page; ?></h1>
                </div><!-- /.col -->
                <!-- <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active"><?= $current_page; ?></li>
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

<?php require('includes/footer.php');  ?>

<script src="ajax/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require_once('add_sowing_modal.php') ; ?>
<?php require_once('sowing_details_model.php') ; ?>
<script src="ajax/manage_job.js"></script>
<script src="ajax/fetch_seed_items.js"></script>
<script src="ajax/fetch_seed_packet_sizes.js"></script>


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

    //     // Close the database connection
    // mysqli_close($conn);
    ?>

    // Event handler for when the modal is shown
    $('#sowingModal').on('show.bs.modal', function (event) {
        // Extract the request_id from the button that triggered the modal
        var button = $(event.relatedTarget);
        var sowing_id = button.data('sowingid');
        
        // AJAX request to fetch request details dynamically
        $.ajax({
            url: 'actions/get_sowing_details.php', // PHP script to fetch request details
            type: 'GET',
            data: { lot_sg_id: sowing_id }, // Send lot_sg_id as data
            success: function(response) {
                // Display the request details inside the modal body
                $('#sowingModal .modal-body').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
        // Event listener for change event on #sowing_lot_status select tag
        $('body').on('change', '.sowing_lot_status', function() {
        //$('.sowing_lot_status').change(function() {
            var lot_sg_id = null; // Replace with a valid lot_sg_id value
            // Retrieve the corresponding lot_sg_id from the data attribute of the closest <tr> element
            lot_sg_id = $(this).closest('td').data('lot-sg-id');

            // Get the selected value from the select tag
            var new_status = $(this).val();

            console.log("lot_sg_id:", lot_sg_id);
            console.log("new_status:", new_status);

            // AJAX request to update lot_status in the database
            $.ajax({
                url: 'actions/update_lot_status.php', // PHP script to handle the request
                type: 'POST',
                data: {
                    lot_sg_id: lot_sg_id,
                    new_status: new_status
                }, // Send lot_sg_id and new_status as data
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
    // $(document).ready(function() {
    //     // Initialize DataTable
    //     var table = $('#example1').DataTable();

    //     // Attach search functionality to the input field
    //     $('#globalSearch').on('keyup', function() {
    //         table.search(this.value).draw();
    //     });
    // });
</script>


