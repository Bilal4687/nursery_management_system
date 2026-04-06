<?php
$current_page = "Request";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

$sid = $_SESSION['user_id'];
// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT 
rq.request_id, rq.request_for, rq.lot_sg_id, rq.item_id, rq.quantity_requested, rq.item_used, rq.item_remaining, rq.item_returned, rq.request_status, rq.supervisor_user_id, rq.created_at, rq.lot_no, rq.tray_item_id, rq.tray_quantity_requested,rq.return_status,
im.item_name, im.category_id, im2.item_name as tray_name, iv.variation_id, im.quantity_in_stock,
iv.variation_type, iv.variation_value,
ic.category_name AS seed_category_name, ic.parent_category_id AS parent_id,
ic2.category_name AS parent_category_name
FROM 
request rq 
JOIN 
items_master im ON rq.item_id = im.item_id
JOIN 
items_master im2 ON rq.tray_item_id = im2.item_id
JOIN 
items_variations iv ON iv.variation_id = im.variation_id
JOIN 
items_categories ic ON im.category_id = ic.category_id
LEFT JOIN 
items_categories ic2 ON ic.parent_category_id = ic2.category_id
WHERE 
rq.supervisor_user_id = $sid ORDER BY rq.request_id DESC";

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

function get_badge_class($status)
{
    switch ($status) {
        case 'Demand Pending':
            return 'badge-warning';
        case 'Demand Approved':
            return 'badge-success';
        case 'Rejected':
            return 'badge-danger';
        case 'Return Pending':
            return 'badge-secondary';
        case 'Return Approved':
            return 'badge-dark';
        default:
            return 'badge-light';
    }
}


?>
<style>
    .btn-demand {
        background: #ffaa08;
    }
    .btn-demand:hover {
        background: #d0f969;
    }
</style>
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
                                        <th>#</th>
                                        <th>Request For</th>
                                        <th>Lot No</th>
                                        <th>Crop Details</th>
                                        <!-- <th>Seed Variety</th> -->
                                        <th>Packets Size</th>
                                        <th>Packets Qty</th>
                                        <!-- <th>Production Qty</th> -->
                                        <th>Tray Size</th>
                                        <th>Tray Qty</th>
                                        <!-- <th>Sowing Date</th> -->
                                        <th>Request Status</th>
                                        <!-- <th>Lot Status</th> -->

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
                                    $sr_no = 1;

                                    // Assuming you have fetched data from the database and stored it in $results array
                                    foreach ($results as $row) {
                                    ?>
                                        <tr>
                                            <td><?php echo $sr_no; ?></td>
                                            <td><strong class="font-weight-light"><?php echo $row['request_id']; ?> <span class="badge <?php echo $row["request_for"] === "Demand" ? 'badge-warning' : 'badge-dark'; ?>"><?php echo $row["request_for"]; ?></span></strong></td>
                                            <td><strong class="font-weight-light bg-light"><?php echo $row["lot_no"]; ?></strong></td>
                                            <td><strong>
                                                    <?php
                                                    $category_id = $row["category_id"];
                                                    $seedquery = "SELECT category_name FROM `items_categories` WHERE category_id = $category_id";
                                                    $seedresult = mysqli_query($conn, $seedquery); // Execute the query
                                                    // Check if the query was successful and fetch the category name
                                                    if ($seedresult && $seedrow = mysqli_fetch_assoc($seedresult)) {
                                                        echo $seedrow['category_name']; // Display the category name
                                                    } else {
                                                        echo "Error fetching category name"; // Display an error message if the query fails
                                                    }
                                                    ?>
                                                </strong>
                                                <strong>
                                                    <?php
                                                    $item_id = $row["item_id"];
                                                    $itemquery = "SELECT item_name FROM `items_master` WHERE item_id = $item_id";
                                                    $itemresult = mysqli_query($conn, $itemquery); // Execute the query
                                                    // Check if the query was successful and fetch the category name
                                                    if ($itemresult && $itemrow = mysqli_fetch_assoc($itemresult)) {
                                                        echo $itemrow['item_name']; // Display the category name
                                                    } else {
                                                        echo "Error fetching category name"; // Display an error message if the query fails
                                                    }
                                                    ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <strong>
                                                    <?php
                                                    $variation_id  = $row["variation_id"];
                                                    $itemquery = "SELECT variation_value, variation_type FROM `items_variations` WHERE variation_id  = $variation_id ";
                                                    $itemresult = mysqli_query($conn, $itemquery); // Execute the query
                                                    // Check if the query was successful and fetch the category name
                                                    if ($itemresult && $itemrow = mysqli_fetch_assoc($itemresult)) {
                                                        echo $itemrow['variation_value'].''.$itemrow['variation_type']; // Display the category name
                                                    } else {
                                                        echo "Error fetching Packet Size"; // Display an error message if the query fails
                                                    }
                                                    ?>
                                                </strong>
                                            </td>
                                            <td><?php echo $row["quantity_requested"]; ?></td>
                                            <td><?php echo $row["tray_name"]; ?></td>
                                            <td><?php echo $row["tray_quantity_requested"]; ?></td>
                                            <!-- <td><?php echo $row["delivery_date"]; ?></td> -->
                                            <!-- <td><?php echo $row["sowing_date"]; ?></td> -->
                                            <!-- <td><?php echo $row["total_production"]; ?></td> -->

                                            <td><strong><span class="badge <?php echo get_badge_class($row["request_status"]); ?>"><?php echo $row["request_status"]; ?></span></strong></td>
                                            <td>
                                                <!-- This condition now checks:

                                            If either:
                                            $row["request_status"] is "Demand Approved" AND $row["return_status"] is "1", OR
                                            $row["request_status"] is "Return Approved"
                                            AND $row["lot_sg_id"] is NULL. -->                  
                                                <?php if ((($row["request_status"] === "Demand Approved" && $row["return_status"] === "1") || $row["request_status"] === "Return Approved") && $row["lot_sg_id"] === NULL) : ?>
                                                    <a class="btn btn-demand btn-sm rounded-pill" href="demand_to_sowing.php?id=<?php echo $row['request_id']; ?>" data-id="<?php echo $row['request_id']; ?>" data-toggle="tooltip" data-placement="top" title="Update Status">
                                                        <i class="fa-solid fa-arrow-right fs-18"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <?php if ($row["request_status"] === "Demand Approved" && $row["return_status"] === "0") : ?>
                                                    <a class="btn btn-dark btn-sm rounded-pill" href="edit_request.php?id=<?php echo $row['request_id']; ?>" data-toggle="tooltip" data-placement="top" title="return">
                                                        <i class="fa fa-arrow-rotate-left fs-18"></i>
                                                    </a>
                                                <?php endif; ?>

                                                <a class="btn btn-primary btn-sm rounded-pill mx-3" href="#" data-toggle="modal" data-target="#requestModal" data-requestid="<?= $row['request_id'] ?>" title="View">
                                                    <i class="fa fa-eye fs-18"></i>
                                                </a>


                                            </td>
                                        </tr>
                                    <?php $sr_no++;
                                    }  ?>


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
<?php require('add_request_modal.php');  ?>
<?php require_once('request_details_model.php');  ?>
<script src="ajax/manage_job.js"></script>
<script src="ajax/fetch_category.js"></script>
<script src="ajax/fetch_seed_items.js"></script>
<script src="ajax/fetch_seed_packet_sizes.js"></script>
<script src="ajax/fetch_trays.js"></script>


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

    // Event handler for when the modal is shown
    $('#requestModal').on('show.bs.modal', function (event) {
        // Extract the request_id from the button that triggered the modal
        var button = $(event.relatedTarget);
        var request_id = button.data('requestid');
        
        // AJAX request to fetch request details dynamically
        $.ajax({
            url: 'actions/get_request_details.php', // PHP script to fetch request details
            type: 'GET',
            data: { request_id: request_id }, // Send request_id as data
            success: function(response) {
                // Display the request details inside the modal body
                $('#requestModal .modal-body').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    });
</script>