<?php
$current_page = "Supervisor SG Sowing & Germinating";
require('includes/header.php');
require('includes/navbar.php');
require('includes/sidebar.php');
require('../config/function.php');

// Initialize an empty array to store results
$results = [];
// $unit = $_SESSION['unit'];

$user_type = $_SESSION['user_type'] ?? ''; // Get the user type from session
$user_unit = $_SESSION['unit'] ?? ''; // Fallback to empty string if unit is not set

// Base query
$sql = "SELECT * FROM `lot_sg` WHERE `lot_status` = 'Sowing' ORDER BY lot_sg_id DESC";

// Add unit filter only for non-admin users
if ($user_type !== 'Admin' && $user_type !== 'SuperAdmin') {
    $sql .= " AND `unit` = ?";
}

// Prepare the statement
$stmt = $conn->prepare($sql);

// Bind the unit parameter only for non-admin users
if ($user_type !== 'Admin' && $user_type !== 'SuperAdmin') {
    $stmt->bind_param("s", $user_unit);
}
// Query to retrieve data from your database
//$sql = "SELECT * FROM `lot_sg` WHERE `lot_status`= 'Sowing' AND `unit` = '$unit' ORDER BY lot_sg_id DESC";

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

function timeElapsedmid($sowingDate) {
    $now = time();
    $sowingTimestamp = strtotime($sowingDate);
    $diff = $now - $sowingTimestamp;
    $days = floor($diff / (60 * 60 * 24)); // Convert seconds to days

    return $days;
}


?>
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Sowing & Germinating</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#" class="text-dark">Home</a></li>
                        <li class="breadcrumb-item active">Sowing</li>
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
                                        <th># </th>
                                        <th>Variety Name</th>
                                        <th>Production Qty</th>
                                        <th>Tray Qty</th>
                                        <th>Sowing Date</th>
                                        <!--<th>Delivery</th>-->
                                        <th>Lot No</th>
                                        
                                        <!-- <th>Packets Qty</th>
                                        <th>Tray Size</th> -->
                                        <th>Lot Status</th>

                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $sr_no = 1;
                                    // Assuming you have fetched data from the database and stored it in $results array
                                    foreach ($results as $row) {
                                    ?>
                                        <tr>
                                            <td><?php echo $sr_no; ?></td>

                                                <td><strong>
                                                    <?php
                                                    // Assuming $editrow['item_id'] holds the value of item_id
                                                    $item_id = $row['item_id'];

                                                    // Query to fetch data from the database
                                                    $cropquery = "SELECT im.item_name, ic.category_name, iv.variation_id, iv.variation_value, iv. variation_type
                                                                FROM items_master im
                                                                JOIN items_categories ic ON im.category_id = ic.category_id
                                                                JOIN items_variations iv ON im.variation_id = iv.variation_id
                                                                WHERE im.item_id = $item_id";

                                                    $cropresult = mysqli_query($conn, $cropquery);
                                                    $croprow = mysqli_fetch_assoc($cropresult);
                                                    echo $croprow['category_name'].' '.$croprow['item_name'];


                                                    ?>
                                                </strong></td>
                                            
                                            
                                            
                                            
                                            <!-- <td><?php echo $row["packets_qty"]; ?></td> -->
                                            
                                            <!-- <td><?php echo $row["tray_item_id"]; ?></td> -->
                                            <td><strong><?php echo $row["total_production"]; ?></strong></td>
                                            <td><?php echo $row["tray_quantity_requested"]; ?></td>
                                            <td><?php echo date('d-M-Y', strtotime($row["sowing_date"])); ?></td>
                                            <!--<td>-->
                                                <?php 
                                                
                                                $delivery_date = formatDateRange($row["delivery_date"]);
                                                //  echo $delivery_date; 
                                            // Function to calculate time elapsed

                                        

                                                    // Get time elapsed
                                                    $timeElapsedname = timeElapsedmid($row['sowing_date']);

                                                    // Determine text color based on time elapsed
                                                    if ($timeElapsedname >= 5 && $timeElapsedname <= 7) {
                                                        $timecolor = "orange";       // Corresponds to yellow badge
                                                    } elseif ($timeElapsedname >= 8) {
                                                        $timecolor = "crimson";      // Corresponds to red badge
                                                    } else {
                                                        $timecolor = "#a8cf45";      // Corresponds to green badge
                                                    }
            

                                             ?>
                                             <!--</td>-->
                                             <td>
                                            <span class="badge badge-dark">
                                                <?php echo $row["lot_no"]; ?> 
                                            </span> 
                                            (
                                            <span style="color: <?php echo $timecolor; ?>; font-weight: bold;">
                                                <?php $timeElapsed = timeElapsed(datetime: $row['sowing_date']); echo $timeElapsed; ?>
                                            </span>
                                            <span style="color: <?php echo $timeElapsedname >= 5 ? ($timeElapsedname >= 8 ? 'crimson' : 'orange') : '#a8cf45'; ?>; font-weight: bold;">
                                                <?php echo $row["lot_status"] === 'Sowing' ? 'Under Germination' : $row["lot_status"]; ?>
                                            </span>
                                            )
                                        </td>

                                            <td data-lot-sg-id="<?php echo $row['lot_sg_id']; ?>">
                                                <select class="form-control sowing_lot_status" name="lot_status" id="sowing_lot_status">
                                                    <option value="" selected disabled> Select</option>
                                                    <option value="Sowing" <?php echo ($row['lot_status'] == 'Sowing') ? 'selected' : ''; ?>>Under Germination</option>
                                                    <!-- <option value="Germinating" <?php echo ($row['lot_status'] == 'Germinating') ? 'selected' : ''; ?>> Germinating</option> -->
                                                    <option value="Germinated" <?php echo ($row['lot_status'] == 'Germinated') ? 'selected' : ''; ?>> Germinated</option>
                                                    <!-- <option value="Done" <?php echo ($row['lot_status'] == 'Done') ? 'selected' : ''; ?>> Done</option> -->
                                                </select>
                                            </td>
                                            
                                            <td>
                                                <a class="btn btn-primary btn-sm rounded-pill batch_details" href="#" data-toggle="modal" data-target="#sowingModal" data-sowingid="<?= $row['lot_sg_id'] ?>" data-toggle="tooltip" data-placement="top" title="Show">
                                                    <i class="fa fa-eye fs-18"></i>
                                                </a>
                                                <?php if ($row["lot_status"] === "Sowing") : ?>
                                                <a class="btn btn-secondary btn-sm rounded-pill" href="supervisor_sg_edit_sowing.php?id=<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Add Workers">
                                                    <i class="fa fa-user-group fs-18"></i>
                                                </a>
                                                <?php endif; ?>
                                                <!-- <a class="btn btn-danger btn-sm rounded-pill delete-record" href="#" data-id="<?php echo $row['lot_sg_id']; ?>" data-toggle="tooltip" data-placement="top" title="Delete">
                                                    <i class="fa fa-trash fs-18"></i>
                                                </a> -->
                                            </td>
                                        </tr>
                                    <?php $sr_no++;
                                    } ?>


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
</div>


<?php require('includes/footer.php'); ?>
<script src="ajax/supervisor_sg/update_status.js"></script>
<!-- /.content-wrapper -->
<?php require_once('supervisor_sg_add_sowing_modal.php')  ?>
<?php require_once('supervisor_sg_sowing_details_model.php')  ?>
<script src="ajax/supervisor_sg/manage_job.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_items.js"></script>
<script src="ajax/supervisor_sg/fetch_seed_packet_sizes.js"></script>


<script src="ajax/supervisor_sg/delete_job.js"></script>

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
            url: 'actions/supervisor_sg/get_sowing_details.php', // PHP script to fetch request details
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
       // $('.sowing_lot_status').change(function() {
            var lot_sg_id = null; // Replace with a valid lot_sg_id value
            // Retrieve the corresponding lot_sg_id from the data attribute of the closest <tr> element
            lot_sg_id = $(this).closest('td').data('lot-sg-id');

            // Get the selected value from the select tag
            var new_status = $(this).val();

            console.log("lot_sg_id:", lot_sg_id);
            console.log("new_status:", new_status);

            // AJAX request to update lot_status in the database
            $.ajax({
                url: 'actions/supervisor_sg/update_lot_status.php', // PHP script to handle the request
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
