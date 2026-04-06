<?php
$current_page = "Request";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT * FROM lot_sg WHERE stock_officer_approval = 'pending'";

// Execute the query
$result = mysqli_query($conn, $sql);

// Check if the query was successful
if ($result) {
    // Fetch associative array of each row and add it to the $results array
    while ($row = mysqli_fetch_assoc($result)) {
        $results[] = $row;
    }
} else {
    // If the query failed, handle the error (e.g., display an error message)
    echo "Error: " . mysqli_error($conn);
}




?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Request</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Request</li>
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
                                        Add New</button>
                                </div>
                            </div>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body table-responsive ">
                            <table class="table nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th># </th>
                                        <th>Seed </th>
                                        <th>Seed Variety</th>
                                        <th>Packets Size</th>
                                        <th>Packets Qty</th>
                                        <th>Tray Size</th>
                                        <th>Tray Qty</th>
                                        <th>Sowing Date</th>
                                        <th>Delivery</th>
                                        <th>Production Qty</th>
                                        <th>Lot No</th>
                                        <th>Lot Status</th>

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Assume $posts is an array of posts retrieved from the database
                                    // Each post should have a 'created_at' field indicating the time it was inserted
                                    // foreach ($posts as $post) {
                                    //     $timeElapsed = timeElapsed($post['created_at']);
                                    //     echo $post['content'] . ' - ' . $timeElapsed . '<br>';
                                    // }
                                    ?>
                                    <?php
                                    // Assuming you have fetched data from the database and stored it in $results array
                                    foreach ($results as $row) {
                                    ?>
                                        <tr>
                                            <td><?php echo $row['lot_sg_id']; ?></td>
                                            <td><strong>
                                                <?php
                                                $category_id = $row["seed_id"];
                                                $seedquery = "SELECT category_name FROM `items_categories` WHERE category_id = $category_id"; 
                                                $seedresult = mysqli_query($conn, $seedquery); // Execute the query
                                                // Check if the query was successful and fetch the category name
                                                if ($seedresult && $seedrow = mysqli_fetch_assoc($seedresult)) {
                                                    echo $seedrow['category_name']; // Display the category name
                                                } else {
                                                    echo "Error fetching category name"; // Display an error message if the query fails
                                                }
                                                ?>
                                            </strong></td>
                                            <td><strong>
                                                <?php
                                                $item_id = $row["seed_variety_id"];
                                                $itemquery = "SELECT item_name FROM `items_master` WHERE item_id = $item_id"; 
                                                $itemresult = mysqli_query($conn, $itemquery); // Execute the query
                                                // Check if the query was successful and fetch the category name
                                                if ($itemresult && $itemrow = mysqli_fetch_assoc($itemresult)) {
                                                    echo $itemrow['item_name']; // Display the category name
                                                } else {
                                                    echo "Error fetching category name"; // Display an error message if the query fails
                                                }
                                                ?>
                                            </strong></td>
                                            <td>
                                            <strong>
                                                <?php
                                                $variation_id  = $row["packets_size"];
                                                $itemquery = "SELECT variation_value FROM `items_variations` WHERE variation_id  = $variation_id "; 
                                                $itemresult = mysqli_query($conn, $itemquery); // Execute the query
                                                // Check if the query was successful and fetch the category name
                                                if ($itemresult && $itemrow = mysqli_fetch_assoc($itemresult)) {
                                                    echo $itemrow['variation_value']; // Display the category name
                                                } else {
                                                    echo "Error fetching Packet Size"; // Display an error message if the query fails
                                                }
                                                ?>
                                            </strong>
                                            </td>
                                            <td><?php echo $row["packets_qty"]; ?></td>
                                            <td><?php echo $row["tray_size"]; ?></td>
                                            <td><?php echo $row["tray_qty"]; ?></td>
                                            <td><?php echo $row["sowing_date"]; ?></td>
                                            <td><?php echo $row["delivery_date"]; ?></td>
                                            <td><?php echo $row["total_production"]; ?></td>
                                            <td><strong><?php echo $row["lot_no"]; ?></strong></td>
                                            <td><strong><?php echo $row["lot_status"]; ?></strong></td>
                                            <td>
                                                <a class="btn btn-primary btn-sm rounded-pill batch_details" href="#" data-toggle="tooltip" data-placement="top" title="Show">
                                                    <i class="fa fa-eye fs-18"></i>
                                                </a>
                                                <a class="btn btn-info btn-sm rounded-pill" href="edit_preparations.php?id=<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Edit">
                                                    <i class="fa fa-pencil fs-18"></i>
                                                </a>
                                                <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                    <i class="fa fa-trash fs-18"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php } ?>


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
<?php require('add_request_modal.php')  ?>
<?php require_once('batch_details_model.php')  ?>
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

    // Close the database connection
mysqli_close($conn);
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
        $('.batch_details').click(function() {

            // Open the modal
            $('.batch_details_model').modal('show');
        });
    });
</script>