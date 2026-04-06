<?php
$current_page = "Transportation";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

$sid = $_SESSION['user_id'];
// Initialize an empty array to store results
$results = [];

// Query to retrieve data from your database
$sql = "SELECT t.transport_id, t.driver_name, t.vehicle_no, t.entry_reading, t.exit_reading, t.platform_no, t.out_date,
o.order_id, o.order_date, oi.item_id, im.item_name, ic.category_name, d.total_alloted_trays
FROM orders o
JOIN order_items oi ON o.order_id = oi.order_id
JOIN items_master im ON oi.item_id = im.item_id
JOIN items_categories ic ON im.category_id = ic.category_id
JOIN delivery d ON o.order_id = d.order_id
JOIN transports t ON o.order_id = t.order_id";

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
                    <h1 class="m-0">Transport List</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Transport List</li>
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
                            <table class="table nowrap" id="example1">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Order id</th>
                                        <th>Driver Name</th>
                                        <th>Vehicle No</th>
                                        <th>Variety Name</th>
                                        <th>Entry Reading</th>
                                        <th>Exit Reading</th>
                                        <th>Platform No</th>
                                        <th>Date</th>
                                        <!-- <th>Lot Count</th> -->
                                       
                                        <!-- <th>Sowing Date</th> -->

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
                                            <td><?php echo $row["order_id"]; ?></td>
                                            
                                            <td><strong class="font-weight-dark"><?php echo $row["driver_name"]; ?></strong></td>
                                            <td><strong class="font-weight-dark "><span class="badge badge-success"><?php echo $row["vehicle_no"]; ?></span></strong></td>
                                            <td><strong class="font-weight-dark "><?php echo $row["category_name"].'-'.$row["item_name"].'('.$row["total_alloted_trays"].' trays)'; ?></span></strong></td>
                                            <td><?php echo $row["entry_reading"]; ?></td>
                                            <td><?php echo $row["exit_reading"]; ?></td>
                                            <td><?php echo $row["platform_no"]; ?></td>
                                            <!-- <td><?php echo $row["lot_count"]; ?></td> -->
                                            <td><?php echo $row["out_date"]; ?></td>
                                            <!-- <td><?php echo $row["total_production"]; ?></td> -->

                                            <!-- <td><strong><span class="badge <?php echo get_badge_class($row["lot_status"]); ?>"><?php echo $row["lot_status"]; ?></span></strong></td> -->
                                            <td>
                                                <!-- This condition now checks:

                                            If either:
                                            $row["lot_status"] is "Demand Approved" AND $row["return_status"] is "1", OR
                                            $row["lot_status"] is "Return Approved"
                                            AND $row["lot_sg_id"] is NULL. -->                  
                                                
                                                    <!-- <a class="btn btn-demand btn-sm rounded-pill" href="predelivery.php?id=<?php echo $row['transport_id']; ?>" data-id="<?php echo $row['transport_id']; ?>" data-toggle="tooltip" data-placement="top" title="Update Status">
                                                        <i class="fa-solid fa-arrow-right fs-18"></i>
                                                    </a> -->
                                                

                                               
                                                    
                                                    
                                                    <button class="order_details btn btn-primary btn-sm rounded-pill" data-toggle="modal" data-target="#orderModal" data-orderid="<?= $row['order_id'] ?>"; title="View">
                                                        <i class="fa fa-eye fs-18"></i>
                                                    </button>
                                                    <a class="btn btn-demand btn-sm rounded-pill" href="edit_transport.php?id=<?php echo $row['transport_id']; ?>" data-toggle="tooltip" data-placement="top" title="Edit Transport">
                                                        <!--<i class="fa fa-arrow-right fs-18"></i>-->
                                                        <i class="fa-solid fa-truck-arrow-right fs-18"></i>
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
<script src="ajax/dd_officer/update_status.js"></script>
<!-- /.content-wrapper -->
<!-- /.content-wrapper -->
<?php require_once('models/dd_officer/add_order_modal.php'); ?>
<?php require_once('models/dd_officer/order_details_modal.php') ; ?>

<script src="ajax/dd_officer/manage_job.js"></script>
<script src="ajax/dd_officer/delete_job.js"></script>

<script>
 // Hide the container (link will also be hidden)
        $('.generate_invoice').hide();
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
    $('#orderModal').on('show.bs.modal', function (event) {
        // Extract the order_id from the button that triggered the modal
        var button = $(event.relatedTarget);
        var order_id = button.data('orderid');
        
        // AJAX request to fetch order details dynamically
        $.ajax({
            url: 'actions/dd_officer/get_transport_details.php', // PHP script to fetch order details
            type: 'GET',
            data: { order_id: order_id }, // Send order_id as data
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